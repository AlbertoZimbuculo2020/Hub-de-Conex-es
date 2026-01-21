<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class TableDataController extends Controller
{
    /**
     * Show records of a specific table.
     */
    public function show(string $table)
    {
        $user = auth()->user();
        $activeConn = $user->databaseConnections()->where('is_active', true)->first();
        $records = [];
        $columns = [];
        $dbError = null;
        if ($activeConn) {
            $connectionName = 'dynamic_active';
            Config::set("database.connections.$connectionName", [
                'driver' => $activeConn->driver,
                'host' => $activeConn->host,
                'port' => $activeConn->port,
                'database' => $activeConn->database,
                'username' => $activeConn->username,
                'password' => $activeConn->password ?? '',
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
            ]);
            try {
                // Get column names
                $columns = DB::connection($connectionName)
                    ->getSchemaBuilder()
                    ->getColumnListing($table);
                // Fetch first 100 rows
                $records = DB::connection($connectionName)
                    ->table($table)
                    ->limit(100)
                    ->get()
                    ->toArray();
            } catch (\Exception $e) {
                $dbError = $e->getMessage();
            }
        } else {
            $dbError = 'Nenhuma conexão ativa encontrada.';
        }

        return Inertia::render('Tables/Show', [
            'table' => $table,
            'columns' => $columns,
            'records' => $records,
            'dbError' => $dbError,
        ]);
    }
}
