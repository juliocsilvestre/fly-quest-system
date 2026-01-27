<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Job para processar pareceres de forma assíncrona
 * 
 * Exemplo de uso:
 * ProcessParecerJob::dispatch($parecerId, $dados);
 */
class ProcessParecerJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Número de tentativas antes de falhar
     */
    public $tries = 3;

    /**
     * Timeout do job em segundos
     */
    public $timeout = 120;

    /**
     * ID do parecer a ser processado
     */
    protected $parecerId;

    /**
     * Dados adicionais para processamento
     */
    protected $dados;

    /**
     * Create a new job instance.
     */
    public function __construct($parecerId, array $dados = [])
    {
        $this->parecerId = $parecerId;
        $this->dados = $dados;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Processando parecer #{$this->parecerId}", [
            'dados' => $this->dados,
            'tentativa' => $this->attempts()
        ]);

        try {
            // Aqui você pode adicionar lógica pesada como:
            // - Validação de coordenadas com serviços externos
            // - Processamento de imagens/documentos
            // - Envio de notificações
            // - Geração de relatórios
            // - Integração com APIs externas
            
            // Simulando processamento
            sleep(2);

            // Buscar o parecer
            $parecer = \App\Models\Parecer::find($this->parecerId);
            
            if (!$parecer) {
                throw new \Exception("Parecer não encontrado");
            }

            // Exemplo: atualizar status após processamento
            if (isset($this->dados['auto_aprovar']) && $this->dados['auto_aprovar']) {
                $parecer->status = 'aprovado';
                $parecer->save();
            }

            Log::info("Parecer #{$this->parecerId} processado com sucesso");

        } catch (\Exception $e) {
            Log::error("Erro ao processar parecer #{$this->parecerId}: " . $e->getMessage());
            
            // Se ainda tem tentativas, re-lança a exceção para retry
            if ($this->attempts() < $this->tries) {
                throw $e;
            }
            
            // Última tentativa falhou
            $this->fail($e);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Job ProcessParecerJob falhou definitivamente", [
            'parecer_id' => $this->parecerId,
            'exception' => $exception->getMessage()
        ]);

        // Aqui você pode:
        // - Enviar notificação ao admin
        // - Marcar parecer como "erro no processamento"
        // - Enviar para fila de revisão manual
    }
}
