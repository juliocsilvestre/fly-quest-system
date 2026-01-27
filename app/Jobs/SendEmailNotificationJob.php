<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Job para enviar notificações por email
 * 
 * Exemplo de uso:
 * SendEmailNotificationJob::dispatch($email, $assunto, $mensagem);
 */
class SendEmailNotificationJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;

    protected $email;
    protected $assunto;
    protected $mensagem;

    /**
     * Create a new job instance.
     */
    public function __construct(string $email, string $assunto, string $mensagem)
    {
        $this->email = $email;
        $this->assunto = $assunto;
        $this->mensagem = $mensagem;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Enviando email para {$this->email}", [
            'assunto' => $this->assunto,
            'tentativa' => $this->attempts()
        ]);

        try {
            // Aqui você implementaria o envio real do email
            // Exemplo com um serviço de email:
            // Mail::to($this->email)->send(new NotificationMail($this->assunto, $this->mensagem));
            
            // Simulando envio de email
            sleep(1);

            Log::info("Email enviado com sucesso para {$this->email}");

        } catch (\Exception $e) {
            Log::error("Erro ao enviar email para {$this->email}: " . $e->getMessage());
            
            if ($this->attempts() < $this->tries) {
                throw $e;
            }
            
            $this->fail($e);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Falha definitiva no envio de email", [
            'email' => $this->email,
            'assunto' => $this->assunto,
            'exception' => $exception->getMessage()
        ]);
    }
}
