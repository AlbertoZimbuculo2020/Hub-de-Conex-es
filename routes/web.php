<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $activeConn = $user->databaseConnections()->where('is_active', true)->first();
    $tables = [];
    $dbError = null;
    $dbSize = null;
    $dbSizeFormatted = null;

    // Função para formatar tamanho
    $formatBytes = function($bytes, $precision = 2) {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    };

    if ($activeConn) {
        $connectionName = 'dynamic_active';
        Config::set("database.connections.{$connectionName}", [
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
            if ($activeConn->driver === 'mysql') {
                Config::set("database.connections.{$connectionName}.password", $activeConn->password);
                
                // Obter tamanho do banco de dados
                $sizeResult = DB::connection($connectionName)->select("
                    SELECT 
                        SUM(data_length + index_length) as total_size,
                        SUM(data_length) as data_size,
                        SUM(index_length) as index_size
                    FROM information_schema.TABLES 
                    WHERE table_schema = ?
                ", [$activeConn->database]);
                
                if ($sizeResult && $sizeResult[0]->total_size) {
                    $dbSize = (int) $sizeResult[0]->total_size;
                    $dbSizeFormatted = $formatBytes($dbSize);
                } else {
                    $dbSize = 0;
                    $dbSizeFormatted = '0 B';
                }

                // Obter tabelas com tamanho individual
                $tablesRaw = DB::connection($connectionName)->select("
                    SELECT 
                        table_name,
                        (data_length + index_length) as table_size
                    FROM information_schema.TABLES 
                    WHERE table_schema = ?
                    ORDER BY table_name
                ", [$activeConn->database]);
                
                foreach ($tablesRaw as $table) {
                    $tableName = $table->table_name ?? $table->TABLE_NAME;
                    $tableSize = $table->table_size ?? 0;
                    $tables[] = [
                        'name' => $tableName,
                        'count' => DB::connection($connectionName)->table($tableName)->count(),
                        'size' => (int) $tableSize,
                        'sizeFormatted' => $formatBytes($tableSize)
                    ];
                }
            } else {
                $tables = [['name' => 'Visualização de tabelas suportada apenas para MySQL no momento.', 'count' => 0, 'size' => 0, 'sizeFormatted' => '0 B']];
            }
        } catch (\Exception $e) {
            $message = $e->getMessage();
            if (str_contains($message, 'Access denied')) {
                $dbError = "Acesso Negado: Usuário ou senha incorretos para o banco '{$activeConn->database}'.";
            } elseif (str_contains($message, 'Connection refused') || str_contains($message, 'not reachable')) {
                $dbError = "Servidor Offline: Não foi possível alcançar o host '{$activeConn->host}'.";
            } elseif (str_contains($message, 'Unknown database')) {
                $dbError = "Banco Inexistente: A base de dados '{$activeConn->database}' não foi encontrada.";
            } else {
                $dbError = "Erro na conexão local: " . $message;
            }
        }
    }

    return Inertia::render('Dashboard', [
        'activeConnection' => $activeConn,
        'connections' => $user->databaseConnections()->latest()->get(),
        'tables' => $tables,
        'dbError' => $dbError,
        'dbSize' => $dbSize,
        'dbSizeFormatted' => $dbSizeFormatted,
        'activeConnectionsCount' => $user->databaseConnections()->where('is_active', true)->count(),
        'totalConnectionsCount' => $user->databaseConnections()->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Logs
    Route::get('/logs', [App\Http\Controllers\LogController::class, 'index'])->name('logs.index');

    // Database Connections
    Route::get('/connections', [App\Http\Controllers\DatabaseConnectionController::class, 'index'])->name('connections.index');
    Route::post('/connections', [App\Http\Controllers\DatabaseConnectionController::class, 'store'])->name('connections.store');
    Route::patch('/connections/{databaseConnection}', [App\Http\Controllers\DatabaseConnectionController::class, 'update'])->name('connections.update');
    Route::patch('/connections/{databaseConnection}/activate', [App\Http\Controllers\DatabaseConnectionController::class, 'setActive'])->name('connections.activate');
    Route::post('/connections/test', [App\Http\Controllers\DatabaseConnectionController::class, 'testConnection'])->name('connections.test');
    Route::delete('/connections/{databaseConnection}', [App\Http\Controllers\DatabaseConnectionController::class, 'destroy'])->name('connections.destroy');
    Route::get('/tables/{table}', [App\Http\Controllers\TableDataController::class, 'show'])->name('tables.show');
    
    // Hub API - Para integração com sistemas externos
    Route::get('/api-integration', [App\Http\Controllers\HubApiController::class, 'index'])->name('api-integration.index');
    Route::post('/api/generate-token', [App\Http\Controllers\HubApiController::class, 'generateApiToken'])->name('api.generate-token');
});

require __DIR__.'/auth.php';
