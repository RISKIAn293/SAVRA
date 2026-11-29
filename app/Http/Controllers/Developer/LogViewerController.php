<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LogViewerController extends Controller
{
    public function index(Request $request)
    {
        $logPath = storage_path('logs/laravel.log');
        $logEntries = [];
        $fileSize = 0;

        if (File::exists($logPath)) {
            $fileSize = round(File::size($logPath) / 1024, 2); // KB

            // Read last 200 lines to avoid high memory
            $lines = file($logPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $lastLines = array_slice($lines, -150);

            $currentEntry = null;
            foreach ($lastLines as $line) {
                if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\] (\w+)\.(\w+): (.*)/', $line, $matches)) {
                    if ($currentEntry) {
                        $logEntries[] = $currentEntry;
                    }
                    $currentEntry = [
                        'timestamp' => $matches[1],
                        'env' => $matches[2],
                        'level' => strtoupper($matches[3]),
                        'message' => $matches[4],
                        'stack' => '',
                    ];
                } elseif ($currentEntry) {
                    $currentEntry['stack'] .= "\n" . $line;
                }
            }
            if ($currentEntry) {
                $logEntries[] = $currentEntry;
            }

            $logEntries = array_reverse($logEntries);
        }

        return view('developer.logs.index', compact('logEntries', 'fileSize'));
    }

    public function clear()
    {
        $logPath = storage_path('logs/laravel.log');
        if (File::exists($logPath)) {
            File::put($logPath, '');
        }

        return back()->with('success', 'File log aplikasi berhasil dibersihkan.');
    }
}
