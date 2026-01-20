<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\File;

class LogController extends Controller
{
    public function index()
    {
        $logPath = storage_path('logs/laravel.log');
        $parsedLogs = [];

        if (File::exists($logPath)) {
            $file = file($logPath);
            $lastLines = array_slice($file, -200);
            $fullText = implode("", $lastLines);
            
            // Regex para capturar entradas de log do Laravel
            preg_match_all('/\[(\d{4}-\d{2}-\d{2}[T\s]\d{2}:\d{2}:\d{2}[^\]]*)\]\s*(\w+)\.(\w+):\s*(.+?)(?=\[\d{4}-\d{2}-\d{2}|\Z)/s', $fullText, $matches, PREG_SET_ORDER);
            
            foreach (array_slice($matches, -50) as $match) {
                $datetime = $match[1] ?? '';
                $channel = $match[2] ?? 'sistema';
                $level = strtolower($match[3] ?? 'info');
                $rawMessage = trim($match[4] ?? '');
                
                // Simplificar a mensagem para leigos
                $simpleMessage = $this->simplifyMessage($rawMessage, $level);
                
                // Formatar data para português
                $formattedDate = $this->formatDate($datetime);
                
                // Traduzir nível para português
                $levelPt = $this->translateLevel($level);
                
                $parsedLogs[] = [
                    'datetime' => $formattedDate,
                    'level' => $level,
                    'levelPt' => $levelPt,
                    'message' => $simpleMessage,
                    'channel' => $channel,
                ];
            }
            
            // Inverter para mostrar os mais recentes primeiro
            $parsedLogs = array_reverse($parsedLogs);
        }

        return Inertia::render('Logs/Index', [
            'logs' => $parsedLogs,
            'hasLogs' => !empty($parsedLogs)
        ]);
    }
    
    private function simplifyMessage($raw, $level)
    {
        // Remover stack traces e informações técnicas
        $message = preg_replace('/\{#\d+.*$/s', '', $raw);
        $message = preg_replace('/\{"exception":.*$/s', '', $message);
        $message = preg_replace('/Stack trace:.*$/s', '', $message);
        $message = preg_replace('/\s+at\s+.*$/s', '', $message);
        $message = trim($message);
        
        // Traduções comuns de erros
        $translations = [
            'SQLSTATE' => 'Erro de Banco de Dados',
            'Connection refused' => 'Servidor não alcançável',
            'Access denied' => 'Acesso negado ao banco',
            'Unknown database' => 'Banco de dados não encontrado',
            'Route \[' => 'Página não encontrada',
            'Undefined' => 'Erro interno do sistema',
            'View \[' => 'Tela não encontrada',
            'Class' => 'Componente não encontrado',
            'syntax error' => 'Erro de código',
            'Too many connections' => 'Muitas conexões simultâneas',
            'Out of memory' => 'Memória insuficiente',
            'Permission denied' => 'Permissão negada',
            'File not found' => 'Arquivo não encontrado',
            'Trying to access array offset' => 'Erro ao processar dados',
            'Call to undefined' => 'Função não existe',
            'Invalid argument' => 'Dados inválidos',
        ];
        
        foreach ($translations as $tech => $simple) {
            if (stripos($message, $tech) !== false) {
                // Extrair informação útil se possível
                if ($tech === 'SQLSTATE') {
                    if (preg_match("/table '([^']+)'/i", $message, $m)) {
                        return $simple . ": problema com a tabela '{$m[1]}'";
                    }
                    if (preg_match("/column '([^']+)'/i", $message, $m)) {
                        return $simple . ": coluna '{$m[1]}' não existe";
                    }
                }
                return $simple;
            }
        }
        
        // Limitar tamanho
        if (strlen($message) > 150) {
            $message = substr($message, 0, 147) . '...';
        }
        
        return $message ?: 'Evento do sistema registrado';
    }
    
    private function formatDate($datetime)
    {
        try {
            $date = new \DateTime($datetime);
            $months = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
            $day = $date->format('d');
            $month = $months[(int)$date->format('m') - 1];
            $time = $date->format('H:i');
            return "{$day} {$month}, {$time}";
        } catch (\Exception $e) {
            return $datetime;
        }
    }
    
    private function translateLevel($level)
    {
        $levels = [
            'emergency' => 'Crítico',
            'alert' => 'Alerta',
            'critical' => 'Crítico',
            'error' => 'Erro',
            'warning' => 'Aviso',
            'notice' => 'Aviso',
            'info' => 'Info',
            'debug' => 'Debug',
        ];
        
        return $levels[$level] ?? ucfirst($level);
    }
}
