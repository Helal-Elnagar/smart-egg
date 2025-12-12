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

    public function getUserBalance($userId)
    {
        $wallet = Wallet::query()
            ->where('walletable_type', User::class)
            ->where('walletable_id', $userId)
            ->first();

        return $wallet?->balance ?? 0;
    }

    public function getUserTransactions($userId, $perPage = 15)
    {
        return $this->transactionRepository->getByUser($userId, $perPage);
    }

    public function deposit($userId, $amount, $description = null)
    {
        return DB::transaction(function () use ($userId, $amount, $description) {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', User::class)
                ->where('walletable_id', $userId)
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'walletable_type' => User::class,
                    'walletable_id' => $userId,
                    'balance' => 0,
                ]);
            }

            $balanceBefore = $wallet->balance;
            $balanceAfter = $balanceBefore + $amount;

            $transaction = $this->generateTransaction($userId, $amount, TransactionType::DEPOSIT, TransactionStatus::COMPLETED, $balanceBefore, $balanceAfter, $description);

            $wallet->update(['balance' => $balanceAfter]);

            return $transaction;
        });
    }

    protected function generateTransaction($userId, $amount, $type, $status, $balanceBefore, $balanceAfter, $description = null)
    {
        return $this->transactionRepository->store([
            'user_id' => $userId,
            'transactionable_type' => User::class,
            'transactionable_id' => $userId,
            'type' => $type,
            'status' => $status,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'description' => $description ?? 'Deposit to wallet',
        ]);
    }

    public function withdraw($userId, $amount, $description = null)
    {
        return DB::transaction(function () use ($userId, $amount, $description) {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', User::class)
                ->where('walletable_id', $userId)
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'walletable_type' => User::class,
                    'walletable_id' => $userId,
                    'balance' => 0,
                ]);
            }

            $balanceBefore = $wallet->balance;

            if ($balanceBefore < $amount) {
                throw new \Exception(__('User has insufficient balance'), 400);
            }

            $balanceAfter = $balanceBefore - $amount;

            $transaction = $this->generateTransaction($userId, $amount, TransactionType::WITHDRAWAL, TransactionStatus::PENDING, $balanceBefore, $balanceAfter, $description);

            return $transaction;
        });
    }

    public function transfer($fromUserId, $toUserId, $amount, $description = null)
    {
        return DB::transaction(function () use ($fromUserId, $toUserId, $amount, $description) {
            $fromWallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', User::class)
                ->where('walletable_id', $fromUserId)
                ->first();

            if (! $fromWallet) {
                $fromWallet = Wallet::create([
                    'walletable_type' => User::class,
                    'walletable_id' => $fromUserId,
                    'balance' => 0,
                ]);
            }

            if ($fromWallet->balance < $amount) {
                throw new \Exception('Insufficient balance');
            }

            // Debit from sender
            $fromBalanceBefore = $fromWallet->balance;
            $fromBalanceAfter = $fromBalanceBefore - $amount;

            $this->generateTransaction($fromUserId, $amount, TransactionType::TRANSFER, TransactionStatus::COMPLETED, $fromBalanceBefore, $fromBalanceAfter, $description ?? "Transfer to user #{$toUserId}");

            $fromWallet->update(['balance' => $fromBalanceAfter]);

            // Credit to receiver
            $toWallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', User::class)
                ->where('walletable_id', $toUserId)
                ->first();

            if (! $toWallet) {
                $toWallet = Wallet::create([
                    'walletable_type' => User::class,
                    'walletable_id' => $toUserId,
                    'balance' => 0,
                ]);
            }

            $toBalanceBefore = $toWallet->balance;
            $toBalanceAfter = $toBalanceBefore + $amount;

            $transaction = $this->generateTransaction($toUserId, $amount, TransactionType::DEPOSIT, TransactionStatus::COMPLETED, $toBalanceBefore, $toBalanceAfter, $description ?? "Transfer from user #{$fromUserId}");

            $toWallet->update(['balance' => $toBalanceAfter]);

            return $transaction;
        });
    }

    public function refund($userId, $amount, $description = null)
    {
        return DB::transaction(function () use ($userId, $amount, $description) {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', User::class)
                ->where('walletable_id', $userId)
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'walletable_type' => User::class,
                    'walletable_id' => $userId,
                    'balance' => 0,
                ]);
            }

            $balanceBefore = $wallet->balance;
            $balanceAfter = $balanceBefore + $amount;

            $transaction = $this->generateTransaction($userId, $amount, TransactionType::REFUND, TransactionStatus::COMPLETED, $balanceBefore, $balanceAfter, $description);

            $wallet->update(['balance' => $balanceAfter]);

            return $transaction;
        });
    }

    public function payment($userId, $amount, $description = null)
    {
        return DB::transaction(function () use ($userId, $amount, $description) {
            $wallet = Wallet::query()
                ->lockForUpdate()
                ->where('walletable_type', User::class)
                ->where('walletable_id', $userId)
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'walletable_type' => User::class,
                    'walletable_id' => $userId,
                    'balance' => 0,
                ]);
            }

            $balanceBefore = $wallet->balance;

            if ($balanceBefore < $amount) {
                throw new \Exception('Insufficient balance');
            }

            $balanceAfter = $balanceBefore - $amount;

            $transaction = $this->generateTransaction($userId, $amount, TransactionType::PAYMENT, TransactionStatus::COMPLETED, $balanceBefore, $balanceAfter, $description);

            $wallet->update(['balance' => $balanceAfter]);

            return $transaction;
        });
    }

    public function getAllTransactions($perPage = 15)
    {
        return $this->transactionRepository->paginate($perPage);
    }

    public function getTransaction($id, $userId)
    {
        return $this->transactionRepository->findByUser($id, $userId);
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
            $transaction = $this->transactionRepository->model->findOrFail($transactionId);

            if ($transaction->type !== TransactionType::WITHDRAWAL) {
                throw new \Exception(__('Transaction is not a withdrawal'), 400);
            }

            if ($transaction->status !== TransactionStatus::PENDING) {
                throw new \Exception(__('Only pending withdrawals can be updated'), 400);
            }

            if ($status === TransactionStatus::COMPLETED) {
                // Accept withdrawal - deduct from user wallet
                $wallet = Wallet::query()
                    ->lockForUpdate()
                    ->where('walletable_type', User::class)
                    ->where('walletable_id', $transaction->user_id)
                    ->first();

                if (! $wallet) {
                    $wallet = Wallet::create([
                        'walletable_type' => User::class,
                        'walletable_id' => $transaction->user_id,
                        'balance' => 0,
                    ]);
                }

                $balanceBefore = $wallet->balance;

                if ($balanceBefore < $transaction->amount) {
                    throw new \Exception(__('User has insufficient balance'), 400);
                }

                $balanceAfter = $balanceBefore - $transaction->amount;

                $transaction->update([
                    'status' => $status,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                ]);

                $wallet->update(['balance' => $balanceAfter]);
            } else {
                // Reject withdrawal - just update status
                $transaction->update([
                    'status' => $status,
                ]);
            }

            return $transaction->fresh();
        });
    }
}
