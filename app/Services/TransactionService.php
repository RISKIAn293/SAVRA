<?php

namespace App\Services;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TransactionService
{
    /**
     * Create transaction with atomic DB transaction and audit logging
     */
    public function createTransaction(User $user, array $data): Transaction
    {
        return DB::transaction(function () use ($user, $data) {
            // Verify category
            $category = Category::where('id', $data['category_id'])
                ->availableFor($user->id)
                ->firstOrFail();

            if ($category->type !== $data['type']) {
                throw new InvalidArgumentException("Kategori '{$category->name}' adalah untuk {$category->type}, tidak cocok dengan transaksi {$data['type']}.");
            }

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'type' => $data['type'],
                'amount' => $data['amount'],
                'description' => $data['description'] ?? null,
                'transaction_date' => $data['transaction_date'] ?? now()->toDateString(),
                'source' => $data['source'] ?? 'manual',
            ]);

            AuditLogService::log(
                $user->id,
                'CREATE_TRANSACTION',
                'TRANSACTION',
                "Menambahkan transaksi {$data['type']} sebesar Rp " . number_format($data['amount'], 0, ',', '.') . " pada kategori {$category->name}."
            );

            return $transaction;
        });
    }

    /**
     * Update transaction with ownership check and atomic DB transaction
     */
    public function updateTransaction(Transaction $transaction, array $data, User $user): Transaction
    {
        if ($transaction->user_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException("Anda tidak memiliki izin mengubah transaksi ini.");
        }

        return DB::transaction(function () use ($transaction, $data, $user) {
            $category = Category::where('id', $data['category_id'])
                ->availableFor($user->id)
                ->firstOrFail();

            if ($category->type !== $data['type']) {
                throw new InvalidArgumentException("Kategori '{$category->name}' adalah untuk {$category->type}, tidak cocok dengan transaksi {$data['type']}.");
            }

            $oldAmount = $transaction->amount;
            $oldType = $transaction->type;

            $transaction->update([
                'category_id' => $category->id,
                'type' => $data['type'],
                'amount' => $data['amount'],
                'description' => $data['description'] ?? null,
                'transaction_date' => $data['transaction_date'] ?? $transaction->transaction_date,
            ]);

            AuditLogService::log(
                $user->id,
                'UPDATE_TRANSACTION',
                'TRANSACTION',
                "Memperbarui transaksi ID #{$transaction->id} dari Rp " . number_format($oldAmount, 0, ',', '.') . " menjadi Rp " . number_format($data['amount'], 0, ',', '.') . "."
            );

            return $transaction;
        });
    }

    /**
     * Delete transaction with ownership check
     */
    public function deleteTransaction(Transaction $transaction, User $user): bool
    {
        if ($transaction->user_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException("Anda tidak memiliki izin menghapus transaksi ini.");
        }

        return DB::transaction(function () use ($transaction, $user) {
            $amount = $transaction->amount;
            $type = $transaction->type;
            $id = $transaction->id;

            $transaction->delete();

            AuditLogService::log(
                $user->id,
                'DELETE_TRANSACTION',
                'TRANSACTION',
                "Menghapus transaksi #{$id} ({$type}) sebesar Rp " . number_format($amount, 0, ',', '.') . "."
            );

            return true;
        });
    }
}
