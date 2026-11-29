<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use App\Services\BalanceService;
use App\Services\BudgetService;
use App\Services\SafeToSpendService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SavraIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_and_role_redirects_work_correctly(): void
    {
        $user = User::where('email', 'user@savra.id')->firstOrFail();
        $admin = User::where('email', 'admin@savra.id')->firstOrFail();
        $dev = User::where('email', 'developer@savra.id')->firstOrFail();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('user.dashboard'));
        $this->post('/logout')->assertRedirect(route('login'));

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout')->assertRedirect(route('login'));

        $this->post('/login', ['email' => $dev->email, 'password' => 'password'])
            ->assertRedirect(route('developer.dashboard'));
    }

    public function test_role_middleware_enforces_access_boundaries(): void
    {
        $user = User::where('email', 'user@savra.id')->firstOrFail();
        $admin = User::where('email', 'admin@savra.id')->firstOrFail();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('user.dashboard'));

        $this->actingAs($user)
            ->get(route('developer.dashboard'))
            ->assertRedirect(route('user.dashboard'));

        $this->actingAs($admin)
            ->get(route('developer.dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_transaction_crud_updates_balance_budgets_and_safe_to_spend(): void
    {
        $user = User::where('email', 'user@savra.id')->firstOrFail();
        $balanceService = app(BalanceService::class);
        $budgetService = app(BudgetService::class);
        $safeSpendService = app(SafeToSpendService::class);

        $incomeCat = Category::availableFor($user->id)->where('type', 'income')->firstOrFail();
        $expenseCat = Category::availableFor($user->id)->where('type', 'expense')->firstOrFail();

        $startBalance = $balanceService->getTotalBalance($user);

        // Create income
        $this->actingAs($user)->post(route('user.transactions.store'), [
            'type' => 'income',
            'category_id' => $incomeCat->id,
            'amount' => 1500000,
            'description' => 'Test Income Laravel 13',
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect();

        $this->assertEquals($startBalance + 1500000, $balanceService->getTotalBalance($user));

        // Create/update budget for current month
        $month = (int) now()->format('m');
        $year = (int) now()->format('Y');

        $this->actingAs($user)->post(route('user.budgets.store'), [
            'category_id' => $expenseCat->id,
            'amount' => 1000000,
            'period_month' => $month,
            'period_year' => $year,
        ])->assertRedirect();

        $budget = Budget::where('user_id', $user->id)
            ->where('category_id', $expenseCat->id)
            ->where('period_month', $month)
            ->where('period_year', $year)
            ->firstOrFail();

        $beforeBudgetReport = $budgetService->getMonthlyBudgets($user, $month, $year);
        $beforeSpent = collect($beforeBudgetReport['items'])->firstWhere('model.id', $budget->id)['spent'];

        // Create expense
        $this->actingAs($user)->post(route('user.transactions.store'), [
            'type' => 'expense',
            'category_id' => $expenseCat->id,
            'amount' => 250000,
            'description' => 'Test Expense Laravel 13',
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect();

        $this->assertEquals($startBalance + 1250000, $balanceService->getTotalBalance($user));

        $afterBudgetReport = $budgetService->getMonthlyBudgets($user, $month, $year);
        $afterSpent = collect($afterBudgetReport['items'])->firstWhere('model.id', $budget->id)['spent'];
        $this->assertEquals($beforeSpent + 250000, $afterSpent);

        // Update budget via PUT route
        $this->actingAs($user)->put(route('user.budgets.update', $budget), [
            'amount' => 1200000,
        ])->assertRedirect();
        $this->assertEquals(1200000, (float) $budget->fresh()->amount);

        // Safe-to-spend reflects updated balance
        $safe = $safeSpendService->calculateSafeDailySpend($user);
        $this->assertEquals($startBalance + 1250000, $safe['total_balance']);
    }

    public function test_admin_category_crud_and_user_isolation(): void
    {
        $admin = User::where('email', 'admin@savra.id')->firstOrFail();
        $user1 = User::where('email', 'user@savra.id')->firstOrFail();
        $user2 = User::where('email', 'siti@savra.id')->firstOrFail();

        // Admin creates default category
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Asuransi Kesehatan Test',
            'type' => 'expense',
            'icon' => 'bi-heart-pulse',
            'color' => '#20B8A8',
        ])->assertRedirect();

        $cat = Category::whereNull('user_id')->where('name', 'Asuransi Kesehatan Test')->firstOrFail();

        // Admin updates default category
        $this->actingAs($admin)->put(route('admin.categories.update', $cat), [
            'name' => 'Asuransi Keluarga Test',
            'type' => 'expense',
            'icon' => 'bi-heart-pulse',
            'color' => '#10B981',
        ])->assertRedirect();
        $this->assertEquals('Asuransi Keluarga Test', $cat->fresh()->name);

        // User1 transaction cannot be modified or deleted by User2
        $user1Tx = Transaction::create([
            'user_id' => $user1->id,
            'category_id' => $cat->id,
            'type' => 'expense',
            'amount' => 50000,
            'description' => 'Private tx',
            'transaction_date' => now()->toDateString(),
            'source' => 'manual',
        ]);

        $this->actingAs($user2)->delete(route('user.transactions.destroy', $user1Tx))->assertRedirect();
        $this->assertNotNull(Transaction::find($user1Tx->id));

        // Category deletion is blocked while active transaction exists
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $cat))
            ->assertSessionHas('error');
        $this->assertNotNull(Category::find($cat->id));
    }

    public function test_savings_goal_contribution_updates_progress(): void
    {
        $user = User::where('email', 'user@savra.id')->firstOrFail();

        $this->actingAs($user)->post(route('user.savings.store'), [
            'name' => 'Dana Upgrade L13',
            'target_amount' => 2000000,
            'current_amount' => 500000,
            'target_date' => now()->addMonths(3)->toDateString(),
            'color' => '#20B8A8',
        ])->assertRedirect();

        $goal = SavingsGoal::where('user_id', $user->id)->where('name', 'Dana Upgrade L13')->firstOrFail();
        $this->assertEquals(500000, (float) $goal->current_amount);

        $this->actingAs($user)->post(route('user.savings.contribute', $goal), [
            'amount' => 1500000,
            'contribution_date' => now()->toDateString(),
            'note' => 'Pelunasan target',
        ])->assertRedirect();

        $goal->refresh();
        $this->assertEquals(2000000, (float) $goal->current_amount);
        $this->assertEquals('achieved', $goal->status);
    }
}
