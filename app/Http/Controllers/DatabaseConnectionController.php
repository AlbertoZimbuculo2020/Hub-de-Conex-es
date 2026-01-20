<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\DatabaseConnection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DatabaseConnectionController extends Controller
{
    public function index()
    {
        return Inertia::render('Connections/Index', [
            'connections' => auth()->user()->databaseConnections()->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'connection_name' => 'required|string|max:255',
            'driver' => 'required|in:mysql,pgsql,sqlsrv',
            'host' => 'required|string',
            'port' => 'required|string',
            'database' => 'required|string',
            'username' => 'required|string',
            'password' => 'nullable|string',
        ], [
            'required' => 'O campo :attribute é obrigatório.',
            'in' => 'O driver selecionado é inválido.',
        ]);

        auth()->user()->databaseConnections()->create($validated);

        return back()->with('success', 'Conexão configurada com sucesso!');
    }

    public function testConnection(Request $request)
    {
        $config = $request->validate([
            'driver' => 'required|in:mysql,pgsql,sqlsrv',
            'host' => 'required|string',
            'port' => 'required|string',
            'database' => 'required|string',
            'username' => 'required|string',
            'password' => 'nullable|string',
        ], [
            'required' => 'O campo :attribute é obrigatório.',
        ]);

        $connectionName = 'temp_test_connection';

        // Configura a conexão temporária
        Config::set("database.connections.$connectionName", [
            'driver' => $config['driver'],
            'host' => $config['host'],
            'port' => $config['port'],
            'database' => $config['database'],
            'username' => $config['username'],
            'password' => $config['password'] ?? '',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ]);

        try {
            DB::connection($connectionName)->getPdo();
            return response()->json(['success' => true, 'message' => 'Conexão estabelecida com sucesso!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro ao conectar: ' . $e->getMessage()], 400);
        }
    }

    public function update(Request $request, DatabaseConnection $databaseConnection)
    {
        if ($databaseConnection->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'connection_name' => 'required|string|max:255',
            'driver' => 'required|in:mysql,pgsql,sqlsrv',
            'host' => 'required|string',
            'port' => 'required|string',
            'database' => 'required|string',
            'username' => 'required|string',
            'password' => 'nullable|string',
        ], [
            'required' => 'O campo :attribute é obrigatório.',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $databaseConnection->update($validated);

        return back()->with('success', 'Conexão atualizada com sucesso!');
    }

    public function setActive(DatabaseConnection $databaseConnection)
    {
        if ($databaseConnection->user_id !== auth()->id()) {
            abort(403);
        }

        // Primeiro, desativamos todas as conexões do usuário de forma atômica
        DatabaseConnection::where('user_id', auth()->id())->update(['is_active' => false]);
        
        // Ativamos apenas a selecionada
        $databaseConnection->update(['is_active' => true]);

        return back()->with('success', "Conexão '{$databaseConnection->connection_name}' agora está ativa!");
    }

    public function destroy(DatabaseConnection $databaseConnection)
    {
        if ($databaseConnection->user_id !== auth()->id()) {
            abort(403);
        }

        $databaseConnection->delete();
        return back()->with('success', 'Conexão removida.');
    }
}
