<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DatabaseMonitoringController extends Controller
{
    public function index()
    {
        $dbName = config('database.connections.mysql.database');

        $tables = DB::select("
            SELECT 
                table_name as name, 
                engine, 
                table_rows as rows_count, 
                round(((data_length + index_length) / 1024), 2) as size_kb,
                round((data_length / 1024), 2) as data_kb,
                round((index_length / 1024), 2) as index_kb,
                create_time,
                update_time
            FROM information_schema.TABLES 
            WHERE table_schema = ?
            ORDER BY size_kb DESC
        ", [$dbName]);

        $totalSizeKb = collect($tables)->sum('size_kb');
        $totalRows = collect($tables)->sum('rows_count');

        return view('developer.database.index', compact('tables', 'dbName', 'totalSizeKb', 'totalRows'));
    }
}
