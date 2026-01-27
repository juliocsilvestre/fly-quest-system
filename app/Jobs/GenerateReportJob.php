<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * Job para gerar relatórios pesados
 * 
 * Exemplo de uso:
 * GenerateReportJob::dispatch($tipoRelatorio, $filtros)->onQueue('reports');
 */
class GenerateReportJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 2;
    public $timeout = 300; // 5 minutos para relatórios grandes

    protected $tipoRelatorio;
    protected $filtros;

    /**
     * Create a new job instance.
     */
    public function __construct(string $tipoRelatorio, array $filtros = [])
    {
        $this->tipoRelatorio = $tipoRelatorio;
        $this->filtros = $filtros;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Gerando relatório: {$this->tipoRelatorio}", [
            'filtros' => $this->filtros,
            'tentativa' => $this->attempts()
        ]);

        try {
            $dados = $this->coletarDados();
            $arquivo = $this->gerarArquivo($dados);

            Log::info("Relatório {$this->tipoRelatorio} gerado com sucesso", [
                'arquivo' => $arquivo,
                'registros' => count($dados)
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao gerar relatório {$this->tipoRelatorio}: " . $e->getMessage());
            
            if ($this->attempts() < $this->tries) {
                throw $e;
            }
            
            $this->fail($e);
        }
    }

    /**
     * Coletar dados para o relatório
     */
    private function coletarDados(): array
    {
        // Simulando coleta de dados pesada
        sleep(3);

        switch ($this->tipoRelatorio) {
            case 'pareceres':
                $query = DB::table('pareceres')
                    ->join('users', 'pareceres.user_id', '=', 'users.id')
                    ->join('areas', 'pareceres.area_id', '=', 'areas.id')
                    ->select('pareceres.*', 'users.nome as usuario', 'areas.nome as area');

                if (isset($this->filtros['status'])) {
                    $query->where('pareceres.status', $this->filtros['status']);
                }

                if (isset($this->filtros['data_inicio'])) {
                    $query->where('pareceres.created_at', '>=', $this->filtros['data_inicio']);
                }

                return $query->get()->toArray();

            case 'areas':
                return DB::table('areas')->get()->toArray();

            default:
                throw new \Exception("Tipo de relatório inválido: {$this->tipoRelatorio}");
        }
    }

    /**
     * Gerar arquivo do relatório
     */
    private function gerarArquivo(array $dados): string
    {
        // Aqui você implementaria a geração real do arquivo (CSV, PDF, Excel, etc.)
        $nomeArquivo = "relatorio_{$this->tipoRelatorio}_" . time() . ".csv";
        $caminho = storage_path("reports/{$nomeArquivo}");

        // Criar diretório se não existir
        if (!is_dir(dirname($caminho))) {
            mkdir(dirname($caminho), 0777, true);
        }

        // Simulando geração de arquivo
        file_put_contents($caminho, json_encode($dados, JSON_PRETTY_PRINT));

        return $nomeArquivo;
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Falha definitiva na geração de relatório", [
            'tipo' => $this->tipoRelatorio,
            'filtros' => $this->filtros,
            'exception' => $exception->getMessage()
        ]);
    }
}
