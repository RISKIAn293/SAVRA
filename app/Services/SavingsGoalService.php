<?php

namespace App\Services;

use App\Models\User;
use App\Models\SavingsGoal;
use App\Models\SavingsContribution;
use Illuminate\Support\Facades\DB;

class SavingsGoalService
{
    public function createGoal(User $user, array $data): SavingsGoal
    {
        return DB::transaction(function () use ($user, $data) {
            $goal = SavingsGoal::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'target_amount' => $data['target_amount'],
                'current_amount' => $data['current_amount'] ?? 0,
                'target_date' => $data['target_date'] ?? null,
                'status' => 'in_progress',
                'color' => $data['color'] ?? '#20B8A8',
            ]);

            // If an initial deposit was made
            if (!empty($data['current_amount']) && $data['current_amount'] > 0) {
                SavingsContribution::create([
                    'savings_goal_id' => $goal->id,
                    'amount' => $data['current_amount'],
                    'contribution_date' => now()->toDateString(),
                    'note' => 'Setoran awal tabungan',
                ]);
            }

            AuditLogService::log(
                $user->id,
                'CREATE_SAVINGS_GOAL',
                'SAVINGS',
                "Membuat target tabungan '{$goal->name}' dengan target Rp " . number_format($goal->target_amount, 0, ',', '.') . "."
            );

            return $goal;
        });
    }

    public function updateGoal(SavingsGoal $goal, array $data, User $user): SavingsGoal
    {
        if ($goal->user_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException("Tidak memiliki izin.");
        }

        return DB::transaction(function () use ($goal, $data, $user) {
            $goal->update([
                'name' => $data['name'],
                'target_amount' => $data['target_amount'],
                'target_date' => $data['target_date'] ?? null,
                'status' => $data['status'] ?? $goal->status,
                'color' => $data['color'] ?? $goal->color,
            ]);

            AuditLogService::log(
                $user->id,
                'UPDATE_SAVINGS_GOAL',
                'SAVINGS',
                "Memperbarui target tabungan '{$goal->name}'."
            );

            return $goal;
        });
    }

    public function addContribution(SavingsGoal $goal, array $data, User $user): SavingsContribution
    {
        if ($goal->user_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException("Tidak memiliki izin.");
        }

        return DB::transaction(function () use ($goal, $data, $user) {
            $contribution = SavingsContribution::create([
                'savings_goal_id' => $goal->id,
                'amount' => $data['amount'],
                'contribution_date' => $data['contribution_date'] ?? now()->toDateString(),
                'note' => $data['note'] ?? null,
            ]);

            // Re-aggregate current amount from all contributions for single source of truth
            $totalContributions = (float) $goal->contributions()->sum('amount');
            $goal->current_amount = $totalContributions;

            if ($goal->current_amount >= $goal->target_amount) {
                $goal->status = 'achieved';
            }

            $goal->save();

            AuditLogService::log(
                $user->id,
                'ADD_SAVINGS_CONTRIBUTION',
                'SAVINGS',
                "Menambahkan setoran tabungan sebesar Rp " . number_format($data['amount'], 0, ',', '.') . " pada target '{$goal->name}'."
            );

            return $contribution;
        });
    }

    public function deleteGoal(SavingsGoal $goal, User $user): bool
    {
        if ($goal->user_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException("Tidak memiliki izin.");
        }

        $name = $goal->name;
        $goal->delete();

        AuditLogService::log(
            $user->id,
            'DELETE_SAVINGS_GOAL',
            'SAVINGS',
            "Menghapus target tabungan '{$name}'."
        );

        return true;
    }
}
