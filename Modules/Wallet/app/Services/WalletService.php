<?php

namespace Modules\Wallet\Services;

use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\DB;
use Modules\Wallet\Enums\TransactionStatus;
use Modules\Wallet\Enums\TransactionType;
use Modules\Wallet\Models\Transaction;
use Modules\Wallet\Models\Wallet;
use Modules\Wallet\Repositories\TransactionRepository;

class WalletService
{
    use ApiResponseTrait;

    public function __construct(
        protected TransactionRepository $transactionRepository
    ) {}

    public function getUserBalance($user)
    {
        $wallet = Wallet::query()
            ->where('walletable_type', get_class($user))
            ->where('walletable_id', $user->id)
            ->first();

        return $wallet?->balance ?? 0;
    }

    public function getUserTransactions($user, $perPage = 15, ?string $type = null)
    {
        if (is_numeric($user)) {
            return $this->transactionRepository
                ->getByUser($user, $perPage, $type);
        }

        return $this->transactionRepository
            ->getByOwner(get_class($user), $user->id, $perPage, $type);
    }

    public function deposit($user, $amount, $description = null, $channel = 'card', $paymentMethodId = null, $gatewayReference = null, $status = null)
    {
        // Helper to extract ID/Type
        [$type, $id] = $this->extractWalletable($user);

        return DB::transaction(function () use ($type, $id, $amount, $description, $channel, $paymentMethodId, $gatewayReference, $status) {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', $type)
                ->where('walletable_id', $id)
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'walletable_type' => $type,
                    'walletable_id' => $id,
                    'balance' => 0,
                ]);
            }

            $balanceBefore = $wallet->balance;
            $meta = [
                'channel' => $channel,
                'payment_method_id' => $paymentMethodId,
                'gateway_reference' => $gatewayReference,
                'payment_date' => now()->toDateTimeString(),
            ];

            // Determine status if not provided
            if (is_null($status)) {
                $status = ($channel === 'bank_transfer') ? TransactionStatus::PENDING : TransactionStatus::COMPLETED;
            }

            $balanceAfter = $balanceBefore;
            if ($status === TransactionStatus::COMPLETED) {
                if (! empty($gatewayReference)) {
                    $duplicate = Transaction::query()
                        ->where('type', TransactionType::DEPOSIT)
                        ->where('status', TransactionStatus::COMPLETED)
                        ->where('meta->gateway_reference', $gatewayReference)
                        ->exists();
                    if ($duplicate) {
                        throw new \Exception('Duplicate gateway reference');
                    }
                }
                $balanceAfter = $balanceBefore + $amount;
            }

            $transaction = $this->transactionRepository->store([
                'user_id' => ($type === User::class) ? $id : null,
                'payment_method_id' => $paymentMethodId,
                'transactionable_type' => $type,
                'transactionable_id' => $id,
                'type' => TransactionType::DEPOSIT,
                'status' => $status,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description ?? 'إيداع في المحفظة',
                'meta' => $meta,
            ]);

            if ($status === TransactionStatus::COMPLETED) {
                $wallet->update(['balance' => $balanceAfter]);
            }

            return $transaction;
        });
    }

    protected function extractWalletable($userOrId)
    {
        if (is_numeric($userOrId)) {
            return [User::class, $userOrId];
        }

        return [get_class($userOrId), $userOrId->id];
    }

    public function generateTransaction($userOrId, $amount, $type, $status, $balanceBefore, $balanceAfter, $description = null, $meta = null)
    {
        [$walletableType, $walletableId] = $this->extractWalletable($userOrId);
        $userId = ($walletableType === User::class) ? $walletableId : null;

        return $this->transactionRepository->store([
            'user_id' => $userId,
            'transactionable_type' => $walletableType,
            'transactionable_id' => $walletableId,
            'type' => $type,
            'status' => $status,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'description' => $description ?? 'إيداع في المحفظة',
            'meta' => $meta,
        ]);
    }

    public function deleteLatestTransaction($userOrId, $amount, $type, $description = null)
    {
        [$walletableType, $walletableId] = $this->extractWalletable($userOrId);

        $query = Transaction::query()
            ->where('transactionable_type', $walletableType)
            ->where('transactionable_id', $walletableId)
            ->where('amount', $amount)
            ->where('type', $type);

        if ($description) {
            $query->where('description', $description);
        }

        $transaction = $query->latest()->first();

        if ($transaction) {
            $transaction->delete();

            return true;
        }

        return false;
    }

    public function withdraw($user, $amount, $description = null, array $bankDetails = [])
    {
        [$type, $id] = $this->extractWalletable($user);

        return DB::transaction(function () use ($type, $id, $amount, $description, $user, $bankDetails) {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', $type)
                ->where('walletable_id', $id)
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'walletable_type' => $type,
                    'walletable_id' => $id,
                    'balance' => 0,
                ]);
            }

            $balanceBefore = $wallet->balance;

            // Calculate Tax
            $taxPercent = (float) setting('fees_withdraw_tax_percent', 0);
            $taxAmount = 0;
            $totalDeduction = $amount;
            $meta = $bankDetails;

            if ($taxPercent > 0) {
                $taxAmount = round($amount * $taxPercent / 100, 2);
                $totalDeduction = $amount + $taxAmount;
                $meta = array_merge($meta, [
                    'requested_amount' => $amount,
                    'tax_percent' => $taxPercent,
                    'tax_amount' => $taxAmount,
                    'net_amount' => $amount, // net_amount usually means what user gets, which is the requested amount here
                ]);
            }

            if ($balanceBefore < $totalDeduction) {
                throw new \Exception(__('User has insufficient balance'), 400);
            }

            // For pending withdrawal, balance is not deducted yet, so balance_after reflects current balance.
            // It will be updated when the transaction is completed (approved).
            $balanceAfter = $balanceBefore;

            $transaction = $this->generateTransaction($user, $totalDeduction, TransactionType::WITHDRAWAL, TransactionStatus::PENDING, $balanceBefore, $balanceAfter, $description, $meta);

            // Balance is NOT deducted here. It will be deducted upon Admin approval.
            // $wallet->update(['balance' => $balanceAfter]);

            return $transaction;
        });
    }

    public function transfer($fromUser, $toUser, $amount, $description = null)
    {
        [$fromType, $fromId] = $this->extractWalletable($fromUser);
        [$toType, $toId] = $this->extractWalletable($toUser);

        return DB::transaction(function () use ($fromType, $fromId, $toType, $toId, $fromUser, $toUser, $amount, $description) {
            $fromWallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', $fromType)
                ->where('walletable_id', $fromId)
                ->first();

            if (! $fromWallet) {
                $fromWallet = Wallet::create([
                    'walletable_type' => $fromType,
                    'walletable_id' => $fromId,
                    'balance' => 0,
                ]);
            }

            if ($fromWallet->balance < $amount) {
                throw new \Exception('Insufficient balance');
            }

            // Debit from sender
            $fromBalanceBefore = $fromWallet->balance;
            $fromBalanceAfter = $fromBalanceBefore - $amount;

            $this->generateTransaction($fromUser, $amount, TransactionType::TRANSFER, TransactionStatus::COMPLETED, $fromBalanceBefore, $fromBalanceAfter, $description ?? "تحويل للمستخدم رقم #{$toId}");

            $fromWallet->update(['balance' => $fromBalanceAfter]);

            // Credit to receiver
            $toWallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', $toType)
                ->where('walletable_id', $toId)
                ->first();

            if (! $toWallet) {
                $toWallet = Wallet::create([
                    'walletable_type' => $toType,
                    'walletable_id' => $toId,
                    'balance' => 0,
                ]);
            }

            $toBalanceBefore = $toWallet->balance;
            $toBalanceAfter = $toBalanceBefore + $amount;

            $transaction = $this->generateTransaction($toUser, $amount, TransactionType::DEPOSIT, TransactionStatus::COMPLETED, $toBalanceBefore, $toBalanceAfter, $description ?? "تحويل من المستخدم رقم #{$fromId}");

            $toWallet->update(['balance' => $toBalanceAfter]);

            return $transaction;
        });
    }

    public function refund($user, $amount, $description = null, $meta = null)
    {
        [$type, $id] = $this->extractWalletable($user);

        return DB::transaction(function () use ($type, $id, $amount, $description, $user, $meta) {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', $type)
                ->where('walletable_id', $id)
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'walletable_type' => $type,
                    'walletable_id' => $id,
                    'balance' => 0,
                ]);
            }

            $balanceBefore = $wallet->balance;
            $balanceAfter = $balanceBefore + $amount;

            $transaction = $this->generateTransaction(
                $user,
                $amount,
                TransactionType::REFUND,
                TransactionStatus::COMPLETED,
                $balanceBefore,
                $balanceAfter,
                $description,
                $meta
            );

            $wallet->update(['balance' => $balanceAfter]);

            return $transaction;
        });
    }

    public function payment($user, $amount, $description = null, $meta = null)
    {
        [$type, $id] = $this->extractWalletable($user);

        return DB::transaction(function () use ($type, $id, $amount, $description, $user, $meta) {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', $type)
                ->where('walletable_id', $id)
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'walletable_type' => $type,
                    'walletable_id' => $id,
                    'balance' => 0,
                ]);
            }

            $balanceBefore = $wallet->balance;

            if ($balanceBefore < $amount) {
                throw new \Exception('Insufficient balance');
            }

            $balanceAfter = $balanceBefore - $amount;

            $transaction = $this->generateTransaction($user, $amount, TransactionType::PAYMENT, TransactionStatus::COMPLETED, $balanceBefore, $balanceAfter, $description, $meta);

            $wallet->update(['balance' => $balanceAfter]);

            return $transaction;
        });
    }

    public function getAllTransactions($perPage = 15)
    {
        return $this->transactionRepository->paginate($perPage);
    }

    public function getTransaction($id, $user)
    {
        if (is_numeric($user)) {
            return $this->transactionRepository->findByUser($id, $user);
        }

        return $this->transactionRepository->findByOwner($id, get_class($user), $user->id);
    }

    public function filterTransactions(array $filters, $perPage = 15)
    {
        return $this->transactionRepository->filterTransactions($filters, $perPage);
    }

    /**
     * Update withdrawal status (approve or reject)
     *
     * @param  int  $transactionId
     *
     * @throws \Exception
     */
    public function updateWithdrawalStatus($transactionId, TransactionStatus $status): Transaction
    {
        return DB::transaction(function () use ($transactionId, $status) {
            $transaction = $this->transactionRepository->model->lockForUpdate()->findOrFail($transactionId);

            if ($transaction->type !== TransactionType::WITHDRAWAL) {
                throw new \Exception(__('Transaction is not a withdrawal'), 400);
            }

            if ($transaction->status !== TransactionStatus::PENDING) {
                throw new \Exception(__('Only pending withdrawals can be updated'), 400);
            }

            if ($status === TransactionStatus::COMPLETED) {
                // Accept withdrawal - Deduct Balance NOW
                $wallet = Wallet::query()
                    ->lockForUpdate()
                    ->where('walletable_type', $transaction->transactionable_type)
                    ->where('walletable_id', $transaction->transactionable_id)
                    ->first();

                if (! $wallet) {
                    throw new \Exception(__('Wallet not found'), 404);
                }

                if ($wallet->balance < $transaction->amount) {
                    throw new \Exception(__('Insufficient balance'), 400);
                }

                $balanceBefore = $wallet->balance;
                $balanceAfter = $balanceBefore - $transaction->amount;

                $wallet->update(['balance' => $balanceAfter]);

                $transaction->update([
                    'status' => $status,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                ]);

            } else {
                // Reject withdrawal - No refund needed as it wasn't deducted yet
                $transaction->update([
                    'status' => $status,
                ]);
            }

            return $transaction->fresh();
        });
    }
}
