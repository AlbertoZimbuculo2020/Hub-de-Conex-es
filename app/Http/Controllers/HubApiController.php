<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DatabaseConnection;
use App\Models\User;

class HubApiController extends Controller
{
    /**
     * Retorna as credenciais da conexão ativa do usuário
     * Para uso em sistemas externos (ex: Sistema Negomil)
     */
    public function getActiveConnection(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'api_token' => 'required|string',
        ]);

        // Validar o token do usuário
        $user = User::find($request->user_id);
        
        if (!$user || $user->api_token !== $request->api_token) {
            return response()->json([
                'success' => false,
                'message' => 'Token de acesso inválido ou expirado.'
            ], 401);
        }

        // Buscar a conexão ativa do usuário
        $activeConnection = $user->databaseConnections()
            ->where('is_active', true)
            ->first();

        if (!$activeConnection) {
            return response()->json([
                'success' => false,
                'message' => 'Nenhuma conexão ativa encontrada. Configure uma conexão no Hub.',
                'has_connection' => false,
            ], 404);
        }

        // Testar a conexão antes de retornar
        $testResult = $this->testConnectionInternal($activeConnection);

        if (!$testResult['success']) {
            return response()->json([
                'success' => false,
                'message' => 'A conexão ativa está com problemas: ' . $testResult['message'],
                'has_connection' => true,
                'connection_error' => true,
            ], 500);
        }

        // Atualizar timestamp de última conexão
        $activeConnection->update([
            'last_connected_at' => now()
        ]);

        // Preparar dados garantindo UTF-8 para evitar erros de JSON
        $data = [
            'success' => true,
            'message' => 'Conexão ativa recuperada com sucesso.',
            'connection' => [
                'id' => $activeConnection->id,
                'name' => mb_convert_encoding($activeConnection->connection_name, 'UTF-8', 'UTF-8'),
                'driver' => $activeConnection->driver,
                'host' => $activeConnection->host,
                'port' => $activeConnection->port,
                'database' => $activeConnection->database,
                'username' => $activeConnection->username,
                'password' => (string) $activeConnection->password, // Casting para string
            ],
            'tested' => true,
        ];

        return response()->json($data, 200, [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    /**
     * Teste interno de conexão
     */
    private function testConnectionInternal($connection)
    {
        $connectionName = 'test_connection_' . uniqid();
        
        config(["database.connections.{$connectionName}" => [
            'driver' => $connection->driver,
            'host' => $connection->host,
            'port' => $connection->port,
            'database' => $connection->database,
            'username' => $connection->username,
            'password' => $connection->password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
        ]]);

        try {
            DB::connection($connectionName)->getPdo();
            DB::disconnect($connectionName);
            return ['success' => true, 'message' => 'Conexão testada com sucesso'];
        } catch (\Exception $e) {
            DB::disconnect($connectionName);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Gera um token de API para um usuário
     */
    public function generateApiToken(Request $request)
    {
        $user = $request->user();
        
        // Gerar um token único
        $token = bin2hex(random_bytes(32));
        
        $user->update([
            'api_token' => hash('sha256', $token),
        ]);

        // Redirecionar de volta com os dados na sessão (Padrão Inertia)
        return back()->with([
            'token_generated' => true,
            'generated_token' => $token,
            'success_message' => 'Token gerado com sucesso!',
        ]);
    }

    /**
     * Exibe a página de integração API
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        return inertia('ApiIntegration', [
            'user' => $user,
            'hasToken' => !empty($user->api_token),
            // Os dados abaixo virão automaticamente do session via middleware
        ]);
    }
}
