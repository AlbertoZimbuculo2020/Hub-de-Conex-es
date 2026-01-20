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
        $logs = "";

        if (File::exists($logPath)) {
            // Pegar as últimas 100 linhas
            $file = file($logPath);
            $logs = implode("", array_slice($file, -100));
        } else {
            $logs = "Nenhum log registrado ainda.";
        }

        return Inertia::render('Logs/Index', [
            'logs' => $logs
        ]);
    }
}
