<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User as UserController;
use App\Http\Controllers\Admin as AdminController;
use App\Http\Controllers\Developer as DevController;

// Root redirect
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->isDeveloper()) return redirect()->route('developer.dashboard');
        if ($user->isAdmin()) return redirect()->route('admin.dashboard');
        return redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// USER ROUTES (Role: user)
// ==========================================
Route::middleware(['auth', 'active', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController\DashboardController::class, 'index'])->name('dashboard');

    // Transactions
    Route::get('/transactions', [UserController\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/income', [UserController\TransactionController::class, 'income'])->name('transactions.income');
    Route::get('/transactions/expense', [UserController\TransactionController::class, 'expense'])->name('transactions.expense');
    Route::post('/transactions', [UserController\TransactionController::class, 'store'])->name('transactions.store');
    Route::put('/transactions/{transaction}', [UserController\TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transactions/{transaction}', [UserController\TransactionController::class, 'destroy'])->name('transactions.destroy');

    // Categories
    Route::get('/categories', [UserController\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [UserController\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [UserController\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [UserController\CategoryController::class, 'destroy'])->name('categories.destroy');

    // Budgets
    Route::get('/budgets', [UserController\BudgetController::class, 'index'])->name('budgets.index');
    Route::post('/budgets', [UserController\BudgetController::class, 'store'])->name('budgets.store');
    Route::put('/budgets/{budget}', [UserController\BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('/budgets/{budget}', [UserController\BudgetController::class, 'destroy'])->name('budgets.destroy');

    // Daily Safe-to-Spend
    Route::get('/safe-to-spend', [UserController\SafeSpendController::class, 'index'])->name('safe_spend.index');

    // Savings Goals
    Route::get('/savings', [UserController\SavingsController::class, 'index'])->name('savings.index');
    Route::post('/savings', [UserController\SavingsController::class, 'store'])->name('savings.store');
    Route::put('/savings/{savingsGoal}', [UserController\SavingsController::class, 'update'])->name('savings.update');
    Route::post('/savings/{savingsGoal}/contribute', [UserController\SavingsController::class, 'contribute'])->name('savings.contribute');
    Route::delete('/savings/{savingsGoal}', [UserController\SavingsController::class, 'destroy'])->name('savings.destroy');

    // Spending Intelligence
    Route::get('/spending-intelligence', [UserController\SpendingIntelligenceController::class, 'index'])->name('spending_intelligence.index');

    // What-If Purchase Simulator
    Route::get('/simulator', [UserController\SimulatorController::class, 'index'])->name('simulator.index');

    // Financial Forecast
    Route::get('/forecast', [UserController\ForecastController::class, 'index'])->name('forecast.index');

    // AI Smart Recording & Finance Assistant
    Route::get('/ai/smart-recording', [UserController\AiController::class, 'smartRecordingPage'])->name('ai.smart_recording');
    Route::post('/ai/smart-recording/parse', [UserController\AiController::class, 'parseRecording'])->name('ai.smart_recording.parse');
    Route::post('/ai/smart-recording/confirm', [UserController\AiController::class, 'confirmRecording'])->name('ai.smart_recording.confirm');
    Route::get('/ai/assistant', [UserController\AiController::class, 'assistantPage'])->name('ai.assistant');
    Route::post('/ai/assistant/chat', [UserController\AiController::class, 'assistantChat'])->name('ai.assistant.chat');

    // Financial Calendar
    Route::get('/calendar', [UserController\CalendarController::class, 'index'])->name('calendar.index');

    // Reports & Export
    Route::get('/reports', [UserController\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [UserController\ReportController::class, 'exportCsv'])->name('reports.export_csv');

    // Support
    Route::get('/support', [UserController\SupportController::class, 'index'])->name('support.index');
    Route::post('/support', [UserController\SupportController::class, 'store'])->name('support.store');

    // Profile & Financial Settings
    Route::get('/profile', [UserController\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [UserController\ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/financial', [UserController\ProfileController::class, 'updateFinancialSettings'])->name('profile.financial');
    Route::put('/profile/password', [UserController\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ==========================================
// ADMIN ROUTES (Role: admin)
// ==========================================
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController\AdminDashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminController\UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminController\UserManagementController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}/toggle-status', [AdminController\UserManagementController::class, 'toggleStatus'])->name('users.toggle_status');
    Route::patch('/users/{user}/update-role', [AdminController\UserManagementController::class, 'updateRole'])->name('users.update_role');

    // Default Category Management
    Route::get('/categories', [AdminController\CategoryManagementController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminController\CategoryManagementController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController\CategoryManagementController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController\CategoryManagementController::class, 'destroy'])->name('categories.destroy');

    // Announcements
    Route::get('/announcements', [AdminController\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AdminController\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::put('/announcements/{announcement}', [AdminController\AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AdminController\AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // Support Tickets Center
    Route::get('/support', [AdminController\SupportCenterController::class, 'index'])->name('support.index');
    Route::put('/support/{ticket}/reply', [AdminController\SupportCenterController::class, 'reply'])->name('support.reply');

    // System Reports
    Route::get('/reports', [AdminController\SystemReportController::class, 'index'])->name('reports.index');

    // Operational Audit Log
    Route::get('/audit', [AdminController\AdminAuditController::class, 'index'])->name('audit.index');
});

// ==========================================
// DEVELOPER ROUTES (Role: developer)
// ==========================================
Route::middleware(['auth', 'active', 'role:developer'])->prefix('developer')->name('developer.')->group(function () {
    Route::get('/dashboard', [DevController\DeveloperDashboardController::class, 'index'])->name('dashboard');

    Route::get('/server', [DevController\ServerMonitoringController::class, 'index'])->name('server.index');
    Route::get('/database', [DevController\DatabaseMonitoringController::class, 'index'])->name('database.index');
    Route::get('/api', [DevController\ApiManagementController::class, 'index'])->name('api.index');

    // AI Configuration & Performance
    Route::get('/ai/config', [DevController\AiConfigController::class, 'index'])->name('ai.config');
    Route::put('/ai/config', [DevController\AiConfigController::class, 'update'])->name('ai.config.update');
    Route::get('/ai/performance', [DevController\AiPerformanceController::class, 'index'])->name('ai.performance');

    // Logs
    Route::get('/logs', [DevController\LogViewerController::class, 'index'])->name('logs.index');
    Route::post('/logs/clear', [DevController\LogViewerController::class, 'clear'])->name('logs.clear');

    // Security
    Route::get('/security', [DevController\SecurityMonitoringController::class, 'index'])->name('security.index');

    // Backup & Recovery
    Route::get('/backup', [DevController\BackupController::class, 'index'])->name('backup.index');
    Route::get('/backup/download-sql', [DevController\BackupController::class, 'downloadSql'])->name('backup.download_sql');

    // System Settings & Feature Flags
    Route::get('/config', [DevController\SystemConfigController::class, 'index'])->name('config.index');
    Route::put('/config', [DevController\SystemConfigController::class, 'update'])->name('config.update');
    Route::get('/features', [DevController\FeatureManagementController::class, 'index'])->name('features.index');
    Route::post('/features/{key}/toggle', [DevController\FeatureManagementController::class, 'toggle'])->name('features.toggle');

    // System Audit Trail
    Route::get('/audit', [DevController\DeveloperAuditController::class, 'index'])->name('audit.index');
});
