<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        $dbName = config('database.connections.mysql.database');
        $tables = DB::select("SHOW TABLES");
        $tableProp = 'Tables_in_' . $dbName;

        $tableList = [];
        foreach ($tables as $t) {
            $tableName = $t->$tableProp ?? array_values((array)$t)[0];
            $count = DB::table($tableName)->count();
            $tableList[] = ['name' => $tableName, 'rows' => $count];
        }

        return view('developer.backup.index', compact('dbName', 'tableList'));
    }

    public function downloadSql()
    {
        $dev = Auth::user();
        $dbName = config('database.connections.mysql.database');

        $filename = "savra_db_backup_" . date('Y_m_d_His') . ".sql";

        $headers = [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($dbName) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "-- SAVRA MySQL Database Dump\n");
            fputs($handle, "-- Generated at: " . date('Y-m-d H:i:s') . "\n");
            fputs($handle, "-- Database: {$dbName}\n\n");
            fputs($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");

            $tables = DB::select("SHOW TABLES");
            $tableProp = 'Tables_in_' . $dbName;

            foreach ($tables as $t) {
                $tableName = $t->$tableProp ?? array_values((array)$t)[0];
                fputs($handle, "-- Table: `{$tableName}`\n");
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $createSql = $createTable[0]->{'Create Table'} ?? '';
                fputs($handle, "DROP TABLE IF EXISTS `{$tableName}`;\n");
                fputs($handle, $createSql . ";\n\n");

                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    foreach ($rows as $row) {
                        $values = array_map(function ($val) {
                            if (is_null($val)) return "NULL";
                            return "'" . addslashes((string)$val) . "'";
                        }, (array)$row);

                        fputs($handle, "INSERT INTO `{$tableName}` VALUES (" . implode(', ', $values) . ");\n");
                    }
                    fputs($handle, "\n");
                }
            }

            fputs($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($handle);
        };

        AuditLogService::log($dev->id, 'BACKUP_DATABASE', 'SYSTEM', "Developer mengunduh salinan dump SQL database.");

        return response()->stream($callback, 200, $headers);
    }
}
