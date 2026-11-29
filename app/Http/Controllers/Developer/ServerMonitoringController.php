<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;

class ServerMonitoringController extends Controller
{
    public function index()
    {
        $serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'PHP CLI Server / Apache';
        $os = PHP_OS . ' (' . php_uname('m') . ')';
        $phpVersion = PHP_VERSION;
        $loadedExtensions = get_loaded_extensions();
        sort($loadedExtensions);

        // Memory limit & execution limit
        $memoryLimit = ini_get('memory_limit');
        $maxExecutionTime = ini_get('max_execution_time') . 's';
        $postMaxSize = ini_get('post_max_size');
        $uploadMaxFilesize = ini_get('upload_max_filesize');

        // Disk space
        $diskTotal = @disk_total_space(base_path());
        $diskFree = @disk_free_space(base_path());
        $diskUsed = $diskTotal && $diskFree ? ($diskTotal - $diskFree) : 0;
        $diskTotalGb = $diskTotal ? round($diskTotal / (1024 * 1024 * 1024), 2) : 0;
        $diskFreeGb = $diskFree ? round($diskFree / (1024 * 1024 * 1024), 2) : 0;
        $diskUsedGb = round($diskUsed / (1024 * 1024 * 1024), 2);
        $diskUsedPercent = $diskTotal ? round(($diskUsed / $diskTotal) * 100, 1) : 0;

        return view('developer.server.index', compact(
            'serverSoftware',
            'os',
            'phpVersion',
            'loadedExtensions',
            'memoryLimit',
            'maxExecutionTime',
            'postMaxSize',
            'uploadMaxFilesize',
            'diskTotalGb',
            'diskFreeGb',
            'diskUsedGb',
            'diskUsedPercent'
        ));
    }
}
