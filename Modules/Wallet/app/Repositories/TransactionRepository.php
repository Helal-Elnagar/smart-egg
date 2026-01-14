<?php

namespace Modules\Wallet\Repositories;

use App\Repositories\ModelRepositories;
use Modules\Wallet\Models\Transaction;

class TransactionRepository extends ModelRepositories
{
    public function __construct(Transaction $transaction)
    {
        $this->model = $transaction;
    }

    public function paginate($perPage = 15)
    {
        return $this->model->with(['user', 'transactionable', 'paymentMethod'])->latest()->paginate($perPage);
    }

    public function findWithUser($id)
    {
        return $this->model->with(['user', 'transactionable', 'paymentMethod'])->findOrFail($id);
    }

    public function findByUser($id, $userId)
    {
        return $this->model->where('user_id', $userId)->find($id);
    }

    public function getByUser($userId, $perPage = 15, $type = null)
    {
        $query = Transaction::where('user_id', $userId);

        if ($type) {
            $query->where('type', $type);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findByOwner($id, string $ownerType, int $ownerId)
    {
        return $this->model->with(['user', 'transactionable', 'paymentMethod'])
            ->where('transactionable_type', $ownerType)
            ->where('transactionable_id', $ownerId)
            ->find($id);
    }

    public function getByOwner(
        string $ownerType,
        int $ownerId,
        $perPage = 15,
        ?string $type = null
    ) {
        $query = $this->model->with(['user', 'transactionable', 'paymentMethod'])
            ->where('transactionable_type', $ownerType)
            ->where('transactionable_id', $ownerId);

        if (! empty($type)) {
            $query->where('type', $type);
        }

        return $query->latest()->paginate($perPage);
    }

    public function filterTransactions(array $filters, $perPage = 15)
    {
        $query = $this->model->with(['user', 'transactionable', 'paymentMethod']);

        if (! empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (! empty($filters['transactionable_type'])) {
            $query->where('transactionable_type', $filters['transactionable_type']);
        }

        if (! empty($filters['transactionable_id'])) {
            $query->where('transactionable_id', $filters['transactionable_id']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['reference'])) {
            $query->where('reference', 'like', '%'.$filters['reference'].'%');
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->paginate($perPage);
    }
}
