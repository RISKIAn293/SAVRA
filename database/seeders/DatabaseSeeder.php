<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Budget;
use App\Models\SavingsGoal;
use App\Models\SavingsContribution;
use App\Models\Announcement;
use App\Models\SupportTicket;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $developer = User::firstOrCreate(
            ['email' => 'developer@savra.id'],
            [
                'name' => 'SAVRA Lead Developer',
                'password' => Hash::make('password'),
                'role' => 'developer',
                'status' => 'active',
                'phone' => '081234567890',
                'initial_balance' => 0.00,
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@savra.id'],
            [
                'name' => 'SAVRA Operations Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'phone' => '081234567891',
                'initial_balance' => 0.00,
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@savra.id'],
            [
                'name' => 'Budi Pratama',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'phone' => '081234567892',
                'initial_balance' => 10000000.00,
                'monthly_income_target' => 15000000.00,
                'safe_spend_days' => 30,
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'siti@savra.id'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'phone' => '081234567893',
                'initial_balance' => 5000000.00,
                'monthly_income_target' => 8000000.00,
                'safe_spend_days' => 30,
            ]
        );

        // 2. Default System Categories (user_id = null)
        $categoriesData = [
            // Incomes
            ['name' => 'Gaji Pokok', 'type' => 'income', 'icon' => 'bi-wallet2', 'color' => '#20B8A8'],
            ['name' => 'Bonus & Insentif', 'type' => 'income', 'icon' => 'bi-gift', 'color' => '#8CE6C0'],
            ['name' => 'Freelance / Side Job', 'type' => 'income', 'icon' => 'bi-laptop', 'color' => '#1951fc'],
            ['name' => 'Hasil Usaha / Bisnis', 'type' => 'income', 'icon' => 'bi-briefcase', 'color' => '#203D57'],
            ['name' => 'Investasi & Dividen', 'type' => 'income', 'icon' => 'bi-graph-up-arrow', 'color' => '#3781fc'],
            ['name' => 'Pemasukan Lainnya', 'type' => 'income', 'icon' => 'bi-cash-coin', 'color' => '#64748B'],

            // Expenses
            ['name' => 'Makanan & Minuman', 'type' => 'expense', 'icon' => 'bi-cup-hot', 'color' => '#F27886'],
            ['name' => 'Transportasi & Bensin', 'type' => 'expense', 'icon' => 'bi-car-front', 'color' => '#1951fc'],
            ['name' => 'Kebutuhan Rumah & Kost', 'type' => 'expense', 'icon' => 'bi-house-door', 'color' => '#203D57'],
            ['name' => 'Tagihan, Listrik & Wifi', 'type' => 'expense', 'icon' => 'bi-receipt', 'color' => '#64748B'],
            ['name' => 'Hiburan & Hobi', 'type' => 'expense', 'icon' => 'bi-controller', 'color' => '#cbe9fd'],
            ['name' => 'Kesehatan & Medis', 'type' => 'expense', 'icon' => 'bi-heart-pulse', 'color' => '#F27886'],
            ['name' => 'Pendidikan & Kursus', 'type' => 'expense', 'icon' => 'bi-book', 'color' => '#20B8A8'],
            ['name' => 'Belanja & Pakaian', 'type' => 'expense', 'icon' => 'bi-bag-check', 'color' => '#8CE6C0'],
            ['name' => 'Sosial & Donasi', 'type' => 'expense', 'icon' => 'bi-heart', 'color' => '#20B8A8'],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $cat) {
            $created = Category::firstOrCreate(
                ['name' => $cat['name'], 'type' => $cat['type'], 'user_id' => null],
                ['icon' => $cat['icon'], 'color' => $cat['color']]
            );
            $categoryMap[$cat['name']] = $created;
        }

        // Custom Category for Budi
        $customCat = Category::firstOrCreate(
            ['name' => 'Koleksi Action Figure', 'user_id' => $user->id],
            ['type' => 'expense', 'icon' => 'bi-trophy', 'color' => '#1951fc']
        );
        $categoryMap['Koleksi Action Figure'] = $customCat;

        // 3. Budgets for Budi
        $now = Carbon::now();
        $currentMonth = (int) $now->format('m');
        $currentYear = (int) $now->format('Y');

        $budgetsConfig = [
            ['cat' => 'Makanan & Minuman', 'amount' => 3000000.00],
            ['cat' => 'Transportasi & Bensin', 'amount' => 1500000.00],
            ['cat' => 'Kebutuhan Rumah & Kost', 'amount' => 2500000.00],
            ['cat' => 'Tagihan, Listrik & Wifi', 'amount' => 1200000.00],
            ['cat' => 'Hiburan & Hobi', 'amount' => 1000000.00],
            ['cat' => 'Belanja & Pakaian', 'amount' => 1500000.00],
        ];

        foreach ($budgetsConfig as $b) {
            if (isset($categoryMap[$b['cat']])) {
                Budget::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'category_id' => $categoryMap[$b['cat']]->id,
                        'period_month' => $currentMonth,
                        'period_year' => $currentYear,
                    ],
                    ['amount' => $b['amount']]
                );
            }
        }

        // 4. Transactions for Budi
        if (Transaction::where('user_id', $user->id)->count() === 0) {
            $transactionsData = [
                // Incomes this month
                ['cat' => 'Gaji Pokok', 'type' => 'income', 'amount' => 12000000.00, 'desc' => 'Gaji Bulanan PT Maju Bersama', 'days_ago' => 15],
                ['cat' => 'Freelance / Side Job', 'type' => 'income', 'amount' => 3500000.00, 'desc' => 'Desain Landing Page Klien Tech', 'days_ago' => 10],
                ['cat' => 'Bonus & Insentif', 'type' => 'income', 'amount' => 1500000.00, 'desc' => 'Bonus Kuartal', 'days_ago' => 5],

                // Expenses this month
                ['cat' => 'Makanan & Minuman', 'type' => 'expense', 'amount' => 1250000.00, 'desc' => 'Belanja Bulanan Superindo', 'days_ago' => 14],
                ['cat' => 'Makanan & Minuman', 'type' => 'expense', 'amount' => 65000.00, 'desc' => 'Makan Siang Soto Betawi & Es Teh', 'days_ago' => 12],
                ['cat' => 'Makanan & Minuman', 'type' => 'expense', 'amount' => 45000.00, 'desc' => 'Kopi Espresso & Croissant', 'days_ago' => 8],
                ['cat' => 'Makanan & Minuman', 'type' => 'expense', 'amount' => 350000.00, 'desc' => 'Dinner bareng teman di Resto', 'days_ago' => 3],
                ['cat' => 'Transportasi & Bensin', 'type' => 'expense', 'amount' => 350000.00, 'desc' => 'Isi Bensin Pertamax Full Tank', 'days_ago' => 13],
                ['cat' => 'Transportasi & Bensin', 'type' => 'expense', 'amount' => 150000.00, 'desc' => 'Top Up Saldo E-Toll', 'days_ago' => 7],
                ['cat' => 'Kebutuhan Rumah & Kost', 'type' => 'expense', 'amount' => 2000000.00, 'desc' => 'Sewa Apartemen / Kost Bulanan', 'days_ago' => 15],
                ['cat' => 'Tagihan, Listrik & Wifi', 'type' => 'expense', 'amount' => 450000.00, 'desc' => 'Tagihan Wifi IndiHome', 'days_ago' => 11],
                ['cat' => 'Tagihan, Listrik & Wifi', 'type' => 'expense', 'amount' => 350000.00, 'desc' => 'Token Listrik PLN', 'days_ago' => 9],
                ['cat' => 'Hiburan & Hobi', 'type' => 'expense', 'amount' => 186000.00, 'desc' => 'Langganan Netflix Premium', 'days_ago' => 10],
                ['cat' => 'Belanja & Pakaian', 'type' => 'expense', 'amount' => 520000.00, 'desc' => 'Beli Kemeja Kerja Uniqlo', 'days_ago' => 4],
                ['cat' => 'Sosial & Donasi', 'type' => 'expense', 'amount' => 200000.00, 'desc' => 'Sedekah Jumat Berkah', 'days_ago' => 2],
            ];

            foreach ($transactionsData as $t) {
                if (isset($categoryMap[$t['cat']])) {
                    Transaction::create([
                        'user_id' => $user->id,
                        'category_id' => $categoryMap[$t['cat']]->id,
                        'type' => $t['type'],
                        'amount' => $t['amount'],
                        'description' => $t['desc'],
                        'transaction_date' => Carbon::now()->subDays($t['days_ago'])->toDateString(),
                        'source' => 'manual',
                    ]);
                }
            }
        }

        // 5. Savings Goals for Budi
        $goal1 = SavingsGoal::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Dana Darurat 6 Bulan'],
            [
                'target_amount' => 30000000.00,
                'current_amount' => 18000000.00,
                'target_date' => Carbon::now()->addMonths(6)->toDateString(),
                'status' => 'in_progress',
                'color' => '#20B8A8',
            ]
        );

        $goal2 = SavingsGoal::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Liburan ke Jepang Akhir Tahun'],
            [
                'target_amount' => 20000000.00,
                'current_amount' => 8500000.00,
                'target_date' => Carbon::now()->addMonths(8)->toDateString(),
                'status' => 'in_progress',
                'color' => '#1951fc',
            ]
        );

        $goal3 = SavingsGoal::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Upgrade Laptop MacBook Pro M3'],
            [
                'target_amount' => 25000000.00,
                'current_amount' => 25000000.00,
                'target_date' => Carbon::now()->subDays(10)->toDateString(),
                'status' => 'achieved',
                'color' => '#8CE6C0',
            ]
        );

        // Savings contributions
        if ($goal1->contributions()->count() === 0) {
            SavingsContribution::create([
                'savings_goal_id' => $goal1->id,
                'amount' => 10000000.00,
                'contribution_date' => Carbon::now()->subMonths(2)->toDateString(),
                'note' => 'Setoran awal dana darurat',
            ]);
            SavingsContribution::create([
                'savings_goal_id' => $goal1->id,
                'amount' => 8000000.00,
                'contribution_date' => Carbon::now()->subMonth()->toDateString(),
                'note' => 'Setoran bulanan dari sisa gaji',
            ]);
        }

        if ($goal2->contributions()->count() === 0) {
            SavingsContribution::create([
                'savings_goal_id' => $goal2->id,
                'amount' => 5000000.00,
                'contribution_date' => Carbon::now()->subMonths(2)->toDateString(),
                'note' => 'Tabungan awal liburan',
            ]);
            SavingsContribution::create([
                'savings_goal_id' => $goal2->id,
                'amount' => 3500000.00,
                'contribution_date' => Carbon::now()->subDays(15)->toDateString(),
                'note' => 'Setoran dari fee freelance',
            ]);
        }

        // 6. Announcements
        Announcement::firstOrCreate(
            ['title' => 'Selamat Datang di SAVRA v2.0 - Platform Manajemen Keuangan Cerdas'],
            [
                'admin_id' => $admin->id,
                'content' => 'SAVRA hadir dengan antarmuka modern bernuansa Deep Navy & Teal, dilengkapi AI Smart Recording, Kalkulator Daily Safe-to-Spend, serta Simulasi Pembelian What-If.',
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(2),
            ]
        );

        Announcement::firstOrCreate(
            ['title' => 'Tips Mengoptimalkan Daily Safe-to-Spend untuk Kebebasan Finansial'],
            [
                'admin_id' => $admin->id,
                'content' => 'Gunakan fitur Daily Safe-to-Spend setiap hari sebelum memutuskan berbelanja. Fitur ini secara otomatis menghitung batas pengeluaran aman dengan memperhitungkan tabungan dan anggaran wajib.',
                'status' => 'published',
                'published_at' => Carbon::now()->subDay(),
            ]
        );

        // 7. Support Ticket
        SupportTicket::firstOrCreate(
            ['user_id' => $user->id, 'subject' => 'Cara kerja AI Smart Recording'],
            [
                'message' => 'Halo Admin, apakah fitur AI Smart Recording bisa membaca kalimat dengan banyak nominal sekaligus?',
                'status' => 'resolved',
                'priority' => 'low',
                'admin_reply' => 'Halo Budi, ya! AI Smart Recording dapat membedakan pemasukan dan pengeluaran dalam satu kalimat, lalu membuat draft transaksi yang bisa Anda tinjau sebelum disimpan.',
                'replied_at' => Carbon::now()->subHours(12),
            ]
        );

        // 8. System Settings
        $settings = [
            ['key' => 'ai_enabled', 'value' => '1', 'description' => 'Status AI Assistant & Smart Recording (1 = Aktif, 0 = Nonaktif)'],
            ['key' => 'ai_model', 'value' => 'gemini-1.5-flash', 'description' => 'Model AI Default'],
            ['key' => 'gemini_api_key', 'value' => '', 'description' => 'Gemini API Key (Opsional - Heuristic engine berjalan jika kosong)'],
            ['key' => 'allow_user_registration', 'value' => '1', 'description' => 'Izinkan pendaftaran akun baru'],
            ['key' => 'maintenance_mode', 'value' => '0', 'description' => 'Mode pemeliharaan sistem'],
            ['key' => 'default_currency', 'value' => 'IDR', 'description' => 'Mata uang default aplikasi'],
            ['key' => 'app_version', 'value' => '2.5.0', 'description' => 'Versi Sistem SAVRA'],
        ];

        foreach ($settings as $s) {
            SystemSetting::firstOrCreate(
                ['key' => $s['key']],
                ['value' => $s['value'], 'description' => $s['description']]
            );
        }

        // 9. Initial Audit Logs
        AuditLog::create([
            'user_id' => $developer->id,
            'action' => 'SYSTEM_INIT',
            'module' => 'SYSTEM',
            'description' => 'Inisialisasi sistem database SAVRA, migrasi dan seeder berhasil dieksekusi.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Console Seeder',
            'created_at' => Carbon::now(),
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'LOGIN',
            'module' => 'AUTH',
            'description' => 'Pengguna Budi Pratama berhasil masuk ke sistem.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 Chrome Demo',
            'created_at' => Carbon::now()->subHours(2),
        ]);
    }
}
