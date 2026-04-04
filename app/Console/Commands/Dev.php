<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class Dev extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'dev
                            {--host=127.0.0.1 : The host address to serve the application on}
                            {--port=8000 : The port to serve the application on}
                            {--api-port=8001 : The port for the Python API}';

    /**
     * The console command description.
     */
    protected $description = 'Start both Laravel and the Python AI API server together';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $host    = $this->option('host');
        $port    = $this->option('port');
        $apiPort = $this->option('api-port');
        $cwd     = base_path();

        $this->info('');
        $this->info('╔══════════════════════════════════════════════╗');
        $this->info('║       ERU Admission Chatbot — Dev Mode       ║');
        $this->info('╚══════════════════════════════════════════════╝');
        $this->info('');

        // ── Start Python API in background ──────────────────────────
        $this->info('▶ Starting Python AI API on port ' . $apiPort . '...');

        if (PHP_OS_FAMILY === 'Windows') {
            // PowerShell Start-Process launches truly detached background process
            $psArgs = "backend_api:app,--host,0.0.0.0,--port,{$apiPort}";
            $psCmd  = "powershell -NoProfile -NonInteractive -Command \""
                    . "Start-Process -FilePath 'uvicorn' "
                    . "-ArgumentList '{$psArgs}' "
                    . "-WorkingDirectory '{$cwd}' "
                    . "-WindowStyle Hidden\"";
            shell_exec($psCmd);
        } else {
            exec("cd " . escapeshellarg($cwd) . " && uvicorn backend_api:app --host 0.0.0.0 --port {$apiPort} > /dev/null 2>&1 &");
        }

        // Give the embedding model time to load (bge-m3 takes ~5 seconds)
        $this->info('  ⏳ Waiting for Python API to load model...');
        sleep(6);

        $this->info('  ✓ Python API → http://localhost:' . $apiPort);
        $this->info('');

        // ── Start Laravel server (blocking) ─────────────────────────
        $this->info('▶ Starting Laravel on port ' . $port . '...');
        $this->info('  ✓ Laravel    → http://' . $host . ':' . $port);
        $this->info('');
        $this->info('  Press Ctrl+C to stop Laravel.');
        $this->info('  (Python API keeps running in background — kill via Task Manager)');
        $this->info('══════════════════════════════════════════════════');
        $this->info('');

        $this->call('serve', [
            '--host' => $host,
            '--port' => $port,
        ]);
    }
}
