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
                // Configuração específica para MySQL
                Config::set("database.connections.{$connectionName}.password", $activeConn->password);
                
                $tablesRaw = DB::connection($connectionName)->select('SHOW TABLES');
                $key = "Tables_in_{$activeConn->database}";
                foreach ($tablesRaw as $table) {
                    $tables[] = [
                        'name' => $table->$key,
                        'count' => DB::connection($connectionName)->table($table->$key)->count()
                    ];
                }
            } else {
                $tables = [['name' => 'Visualização de tabelas suportada apenas para MySQL no momento.', 'count' => 0]];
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
});

require __DIR__.'/auth.php';
