<?php

namespace App\Services;

use App\Models\User;
use App\Models\Category;
use App\Models\AiUsageLog;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiFinanceService
{
    protected BalanceService $balanceService;
    protected BudgetService $budgetService;
    protected SafeToSpendService $safeToSpendService;
    protected SpendingIntelligenceService $spendingService;

    public function __construct(
        BalanceService $balanceService,
        BudgetService $budgetService,
        SafeToSpendService $safeToSpendService,
        SpendingIntelligenceService $spendingService
    ) {
        $this->balanceService = $balanceService;
        $this->budgetService = $budgetService;
        $this->safeToSpendService = $safeToSpendService;
        $this->spendingService = $spendingService;
    }

    /**
     * Smart Recording Parser: parses natural language into structured draft transactions
     */
    public function parseSmartRecording(string $text, User $user): array
    {
        $categories = Category::availableFor($user->id)->get();
        $apiKey = SystemSetting::get('gemini_api_key') ?: env('GEMINI_API_KEY');

        $drafts = [];

        // If Gemini API is available and configured, attempt AI extraction
        if (!empty($apiKey)) {
            $drafts = $this->extractWithGemini($text, $categories, $apiKey);
        }

        // Fallback to advanced heuristic parser if empty
        if (empty($drafts)) {
            $drafts = $this->extractWithHeuristics($text, $categories);
        }

        // Record AI Usage Log
        AiUsageLog::create([
            'user_id' => $user->id,
            'feature' => 'smart_recording',
            'prompt' => $text,
            'status' => count($drafts) > 0 ? 'success' : 'clarification_needed',
            'token_usage' => strlen($text),
            'created_at' => now(),
        ]);

        return $drafts;
    }

    /**
     * AI Finance Assistant: conversational answers grounded in user's real financial data
     */
    public function askFinanceAssistant(string $query, User $user): array
    {
        $now = Carbon::now();
        $balance = $this->balanceService->getTotalBalance($user);
        $income = $this->balanceService->getTotalIncome($user, 'month');
        $expense = $this->balanceService->getTotalExpense($user, 'month');
        $safeSpend = $this->safeToSpendService->calculateSafeDailySpend($user);
        $topCategories = $this->spendingService->getTopExpenseCategories($user, $now->month, $now->year);
        $savings = $user->savingsGoals()->where('status', 'in_progress')->get();

        $context = [
            'nama_pengguna' => $user->name,
            'total_saldo' => 'Rp ' . number_format($balance, 0, ',', '.'),
            'pemasukan_bulan_ini' => 'Rp ' . number_format($income, 0, ',', '.'),
            'pengeluaran_bulan_ini' => 'Rp ' . number_format($expense, 0, ',', '.'),
            'batas_harian_aman' => 'Rp ' . number_format($safeSpend['daily_safe_limit'], 0, ',', '.'),
            'likuiditas_tersedia' => 'Rp ' . number_format($safeSpend['usable_liquidity'], 0, ',', '.'),
            'sisa_hari_bulan_ini' => $safeSpend['days_remaining'],
            'kategori_terbesar' => $topCategories['categories'][0]['name'] ?? 'Belum ada data',
            'nominal_kategori_terbesar' => isset($topCategories['categories'][0]) ? 'Rp ' . number_format($topCategories['categories'][0]['amount'], 0, ',', '.') : 'Rp 0',
            'jumlah_target_tabungan' => $savings->count(),
        ];

        $apiKey = SystemSetting::get('gemini_api_key') ?: env('GEMINI_API_KEY');
        $answer = null;

        if (!empty($apiKey)) {
            $answer = $this->askGeminiAssistant($query, $context, $apiKey);
        }

        if (empty($answer)) {
            $answer = $this->answerWithHeuristicIntelligence($query, $context, $user);
        }

        // Log to AI usage
        AiUsageLog::create([
            'user_id' => $user->id,
            'feature' => 'finance_assistant',
            'prompt' => $query,
            'status' => 'success',
            'token_usage' => strlen($query) + strlen($answer),
            'created_at' => now(),
        ]);

        return [
            'query' => $query,
            'answer' => $answer,
            'context_summary' => $context,
        ];
    }

    /**
     * Advanced Rule-based Natural Language Heuristic Parser (Indonesian & English)
     */
    protected function extractWithHeuristics(string $text, $categories): array
    {
        $drafts = [];
        $today = now()->toDateString();

        // Split text by conjunctions or punctuation
        $clauses = preg_split('/[,;]|\s+(?:lalu|kemudian|dan|terus|setelah\s+itu|juga)\s+/i', $text);

        foreach ($clauses as $clause) {
            $clause = trim($clause);
            if (empty($clause)) continue;

            // Extract amount: e.g. Rp 5.000.000, Rp50.000, 50rb, 5jt, 50000
            $amount = $this->parseAmount($clause);
            if ($amount <= 0) continue;

            // Determine type: income vs expense
            $isIncome = preg_match('/\b(gaji|honor|fee|terima|menerima|dapat|mendapatkan|transfer masuk|bonus|dividen|investasi|cair)\b/i', $clause);
            $type = $isIncome ? 'income' : 'expense';

            // Find matching category
            $matchedCategory = $this->findBestCategory($clause, $categories, $type);

            $drafts[] = [
                'type' => $type,
                'amount' => $amount,
                'category_id' => $matchedCategory ? $matchedCategory->id : null,
                'category_name' => $matchedCategory ? $matchedCategory->name : ($type === 'income' ? 'Pemasukan Lainnya' : 'Pengeluaran Lainnya'),
                'description' => ucfirst($clause),
                'transaction_date' => $today,
                'source' => 'ai',
            ];
        }

        return $drafts;
    }

    protected function parseAmount(string $str): float
    {
        // Check for "jt" or "juta": e.g. 5jt, 2.5 juta
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(?:jt|juta)\b/i', $str, $m)) {
            $num = (float) str_replace(',', '.', $m[1]);
            return $num * 1000000;
        }

        // Check for "rb" or "ribu": e.g. 50rb, 25 ribu
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(?:rb|ribu|k)\b/i', $str, $m)) {
            $num = (float) str_replace(',', '.', $m[1]);
            return $num * 1000;
        }

        // Check for currency formatted: Rp 5.000.000 or Rp50,000 or bare digits
        if (preg_match('/(?:rp\.?\s*)?(\d{1,3}(?:[.,]\d{3})+(?:[.,]\d{2})?)/i', $str, $m)) {
            $clean = preg_replace('/[^0-9]/', '', $m[1]);
            return (float) $clean;
        }

        // Check for bare numbers >= 1000
        if (preg_match('/\b(\d{4,12})\b/', $str, $m)) {
            return (float) $m[1];
        }

        return 0;
    }

    protected function findBestCategory(string $clause, $categories, string $type)
    {
        $filtered = $categories->where('type', $type);
        $clauseLower = strtolower($clause);

        // Keyword dictionary
        $keywords = [
            'makan' => ['makan', 'lunch', 'dinner', 'sarapan', 'ayam', 'nasi', 'soto', 'bakso', 'pizza', 'kopi', 'coffee', 'starbucks', 'minum', 'snack', 'jajan'],
            'transportasi' => ['bensin', 'pertamax', 'pertalite', 'solar', 'grab', 'gojek', 'maxim', 'uber', 'toll', 'tol', 'parkir', 'service', 'motor', 'mobil', 'kereta', 'krl', 'mrt'],
            'rumah' => ['kost', 'kos', 'apartemen', 'kontrakan', 'sewa', 'galon', 'gas', 'laundry'],
            'tagihan' => ['wifi', 'indihome', 'biznet', 'listrik', 'pln', 'air', 'pdam', 'bpjs', 'pulsa', 'kuota', 'tagihan'],
            'hiburan' => ['netflix', 'spotify', 'bioskop', 'cinema', 'game', 'steam', 'playstation', 'nonton', 'liburan', 'hotel'],
            'kesehatan' => ['obat', 'dokter', 'klinik', 'rumah sakit', 'apotek', 'vitamin', 'medis'],
            'belanja' => ['baju', 'sepatu', 'kemeja', 'celana', 'shopee', 'tokopedia', 'superindo', 'alfamart', 'indomaret', 'mall', 'uniqlo'],
            'gaji' => ['gaji', 'salary', 'payroll', 'upah'],
            'bonus' => ['bonus', 'insentif', 'thr', 'reward'],
            'freelance' => ['freelance', 'proyek', 'klien', 'desain', 'coding', 'web', 'side job'],
            'investasi' => ['saham', 'reksadana', 'crypto', 'dividen', 'bunga', 'emas'],
        ];

        foreach ($filtered as $cat) {
            $catName = strtolower($cat->name);
            if (str_contains($clauseLower, $catName)) {
                return $cat;
            }

            foreach ($keywords as $keyGroup => $words) {
                if (str_contains($catName, $keyGroup)) {
                    foreach ($words as $word) {
                        if (str_contains($clauseLower, $word)) {
                            return $cat;
                        }
                    }
                }
            }
        }

        return $filtered->first();
    }

    /**
     * Intelligent Rule-based Assistant Answers
     */
    protected function answerWithHeuristicIntelligence(string $query, array $ctx, User $user): string
    {
        $q = strtolower($query);

        if (str_contains($q, 'kondisi') || str_contains($q, 'keuangan') || str_contains($q, 'kabar')) {
            return "Halo {$ctx['nama_pengguna']}! Berdasarkan data keuangan Anda saat ini:\n"
                . "• Total Saldo Tersedia: {$ctx['total_saldo']}\n"
                . "• Pemasukan Bulan Ini: {$ctx['pemasukan_bulan_ini']}\n"
                . "• Pengeluaran Bulan Ini: {$ctx['pengeluaran_bulan_ini']}\n"
                . "• Batas Aman Harian (Safe-to-Spend): {$ctx['batas_harian_aman']}/hari untuk sisa {$ctx['sisa_hari_bulan_ini']} hari ke depan.\n"
                . "Secara umum, arus kas Anda berada dalam kondisi yang terpantau aktif. Pastikan menjaga pengeluaran harian tidak melebihi Safe-to-Spend agar tabungan tetap aman!";
        }

        if (str_contains($q, 'kategori') || str_contains($q, 'terbesar') || str_contains($q, 'boros')) {
            return "Pos pengeluaran terbesar Anda bulan ini adalah pada kategori **{$ctx['kategori_terbesar']}** dengan akumulasi pengeluaran sebesar **{$ctx['nominal_kategori_terbesar']}**.\n"
                . "Saran SAVRA: Tinjau kembali detail transaksi pada kategori ini untuk melihat peluang penghematan.";
        }

        if (str_contains($q, 'harian') || str_contains($q, 'safe to spend') || str_contains($q, 'batas')) {
            return "Batas pengeluaran harian aman (Daily Safe-to-Spend) Anda saat ini adalah **{$ctx['batas_harian_aman']} per hari**.\n"
                . "Angka ini dihitung dari sisa likuiditas Anda ({$ctx['likuiditas_tersedia']}) dibagi dengan sisa {$ctx['sisa_hari_bulan_ini']} hari dalam periode berjalan, setelah disisihkan untuk target tabungan.";
        }

        if (str_contains($q, 'beli') || str_contains($q, 'bisa') || str_contains($q, 'mampu') || str_contains($q, 'apakah')) {
            // Check if there is an amount in the query
            $amount = $this->parseAmount($query);
            if ($amount > 0) {
                $safeLimit = $this->safeToSpendService->calculateSafeDailySpend($user);
                $usable = $safeLimit['usable_liquidity'];

                if ($amount <= $safeLimit['daily_safe_limit']) {
                    return "Ya, Anda sangat aman membeli barang tersebut seharga Rp " . number_format($amount, 0, ',', '.') . ". Nominal ini masih berada di bawah batas belanja harian aman Anda ({$ctx['batas_harian_aman']}).";
                } elseif ($amount <= $usable) {
                    $newDaily = round(($usable - $amount) / max(1, $safeLimit['days_remaining']), 0);
                    return "Secara saldo kas Anda mampu (likuiditas: {$ctx['likuiditas_tersedia']}), namun pembelian Rp " . number_format($amount, 0, ',', '.') . " akan menurunkan batas harian aman Anda dari {$ctx['batas_harian_aman']} menjadi sekitar Rp " . number_format($newDaily, 0, ',', '.') . "/hari untuk {$safeLimit['days_remaining']} hari ke depan. Pertimbangkan menggunakan fitur What-If Purchase Simulator!";
                } else {
                    return "Tidak disarankan saat ini. Nominal Rp " . number_format($amount, 0, ',', '.') . " melebihi likuiditas bebas Anda ({$ctx['likuiditas_tersedia']}) setelah memperhitungkan komitmen tabungan.";
                }
            }

            return "Untuk mengevaluasi apakah Anda bisa membeli suatu barang, sebutkan estimasi harganya (misalnya: 'Apakah saya bisa beli headphone seharga 750 ribu?'), atau gunakan fitur What-If Simulator di menu samping.";
        }

        if (str_contains($q, 'tabung') || str_contains($q, 'target')) {
            return "Saat ini Anda memiliki {$ctx['jumlah_target_tabungan']} target tabungan aktif di SAVRA.\n"
                . "Strategi terbaik: Terapkan prinsip 'Pay Yourself First' dengan menyisihkan minimal 10-20% segera setelah menerima gaji, daripada menabung dari sisa pengeluaran di akhir bulan.";
        }

        return "Halo {$ctx['nama_pengguna']}! Saya asisten finansial cerdas SAVRA. Anda dapat menanyakan tentang kondisi saldo, batas belanja harian aman (Safe-to-Spend), kategori pengeluaran terbesar, rekomendasi pembelian barang, atau strategi tabungan. Ada yang bisa saya bantu analisa hari ini?";
    }

    protected function extractWithGemini(string $text, $categories, string $apiKey): array
    {
        try {
            $catList = $categories->map(fn($c) => "ID:{$c->id}, Name:{$c->name}, Type:{$c->type}")->implode("; ");
            $prompt = "Kamu adalah parser transaksi keuangan SAVRA. Ekstrak setiap transaksi dari kalimat pengguna berikut menjadi JSON array murni tanpa format markdown tambahan.\n"
                . "Daftar kategori yang tersedia: [{$catList}].\n"
                . "Format per item: {\"type\": \"income|expense\", \"amount\": number, \"category_id\": number, \"category_name\": string, \"description\": string, \"transaction_date\": \"YYYY-MM-DD\"}.\n"
                . "Hari ini: " . now()->toDateString() . ".\n"
                . "Teks Pengguna: \"{$text}\"";

            $res = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]]
                    ],
                ]);

            if ($res->successful()) {
                $body = $res->json();
                $content = $body['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $cleanJson = trim(preg_replace('/^```json|```$/m', '', $content));
                $parsed = json_decode($cleanJson, true);
                if (is_array($parsed)) {
                    return $parsed;
                }
            }
        } catch (\Throwable $e) {
            // Fallback to heuristic
        }

        return [];
    }

    protected function askGeminiAssistant(string $query, array $context, string $apiKey): ?string
    {
        try {
            $sysPrompt = "Kamu adalah SAVRA AI Finance Consultant profesional, ramah, dan solutif. Jawab pertanyaan pengguna dalam bahasa Indonesia yang elegan dan ringkas.\n"
                . "Konteks keuangan aktual pengguna saat ini:\n"
                . json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n"
                . "Gunakan data aktual di atas secara jujur. Jangan pernah mengarang angka di luar konteks.";

            $res = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [
                        ['parts' => [['text' => "{$sysPrompt}\n\nPertanyaan Pengguna: {$query}"]]]
                    ],
                ]);

            if ($res->successful()) {
                $body = $res->json();
                return $body['candidates'][0]['content']['parts'][0]['text'] ?? null;
            }
        } catch (\Throwable $e) {
            // Fallback
        }

        return null;
    }
}
