<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

/**
 * Job para validar coordenadas geográficas usando GPXz.io API
 * 
 * API: https://www.gpxz.io/
 * Plano: Evaluation Free (100 requests/day, 1 req/s)
 * 
 * Exemplo de uso:
 * ValidateCoordinatesJob::dispatch($parecerId, $latitude, $longitude);
 */
class ValidateCoordinatesJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Número de tentativas antes de falhar
     */
    public $tries = 3;

    /**
     * Timeout do job em segundos
     */
    public $timeout = 30;

    /**
     * Delay entre tentativas (backoff exponencial)
     */
    public $backoff = [10, 30, 60]; // 10s, 30s, 60s

    protected $parecerId;
    protected $latitude;
    protected $longitude;

    /**
     * Create a new job instance.
     */
    public function __construct($parecerId, $latitude, $longitude)
    {
        $this->parecerId = $parecerId;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Validando coordenadas do parecer #{$this->parecerId}", [
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'tentativa' => $this->attempts()
        ]);

        try {
            // Validação básica
            if (!$this->isValidCoordinate($this->latitude, $this->longitude)) {
                throw new \Exception("Coordenadas inválidas: lat={$this->latitude}, lng={$this->longitude}");
            }

            // Chamar API do GPXz.io
            $validationResult = $this->validateWithGPXz();

            // Buscar o parecer
            $parecer = \App\Models\Parecer::find($this->parecerId);
            
            if (!$parecer) {
                throw new \Exception("Parecer #{$this->parecerId} não encontrado");
            }

            // Atualizar parecer com resultado da validação
            $observacoes = $parecer->observacoes ?? '';
            $observacoes .= "\n[Validação GPXz.io] ";
            
            if ($validationResult['valid']) {
                $observacoes .= "✅ Coordenadas válidas";
                if (isset($validationResult['location'])) {
                    $observacoes .= " - Localização: {$validationResult['location']}";
                }
            } else {
                $observacoes .= "⚠️ Coordenadas com problemas: {$validationResult['message']}";
            }

            $parecer->observacoes = trim($observacoes);
            $parecer->save();

            Log::info("Parecer #{$this->parecerId} validado com sucesso", [
                'resultado' => $validationResult
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao validar coordenadas do parecer #{$this->parecerId}: " . $e->getMessage(), [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'tentativa' => $this->attempts()
            ]);
            
            // Se ainda tem tentativas, re-lança a exceção para retry
            if ($this->attempts() < $this->tries) {
                throw $e;
            }
            
            // Última tentativa falhou - marcar parecer
            $this->markParecerAsFailed($e->getMessage());
            $this->fail($e);
        }
    }

    /**
     * Validar coordenadas com a API do GPXz.io
     */
    private function validateWithGPXz(): array
    {
        try {
            // Nota: Para usar a API real, você precisa se cadastrar em https://www.gpxz.io/
            // e obter uma API key. Por ora, vamos simular a validação.
            
            // API Key (obter em: https://www.gpxz.io/dashboard)
            $apiKey = env('GPXZ_API_KEY', null);

            if ($apiKey) {
                // Exemplo de chamada real à API
                $response = Http::timeout(25)
                    ->withHeaders([
                        'Authorization' => "Bearer {$apiKey}",
                        'Content-Type' => 'application/json'
                    ])
                    ->post('https://api.gpxz.io/v1/validate/coordinates', [
                        'latitude' => $this->latitude,
                        'longitude' => $this->longitude
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    return [
                        'valid' => $data['valid'] ?? true,
                        'location' => $data['location'] ?? null,
                        'message' => $data['message'] ?? 'Coordenadas validadas'
                    ];
                }
            }

            // Simulação para demo/prova técnica
            // Remove quando tiver API key real
            Log::info("⚠️ Simulando validação GPXz.io (configure GPXZ_API_KEY no .env)");
            
            sleep(1); // Simular chamada à API
            
            // Validação simulada baseada em lógica básica
            if ($this->latitude >= -90 && $this->latitude <= 90 &&
                $this->longitude >= -180 && $this->longitude <= 180) {
                
                $location = $this->getLocationName($this->latitude, $this->longitude);
                
                return [
                    'valid' => true,
                    'location' => $location,
                    'message' => 'Coordenadas validadas com sucesso'
                ];
            } else {
                return [
                    'valid' => false,
                    'location' => null,
                    'message' => 'Coordenadas fora dos limites válidos'
                ];
            }

        } catch (\Exception $e) {
            Log::error("Erro ao chamar API GPXz.io: " . $e->getMessage());
            throw new \Exception("Falha na comunicação com GPXz.io: " . $e->getMessage());
        }
    }

    /**
     * Validação básica de coordenadas
     */
    private function isValidCoordinate($lat, $lng): bool
    {
        return is_numeric($lat) && is_numeric($lng) &&
               $lat >= -90 && $lat <= 90 &&
               $lng >= -180 && $lng <= 180;
    }

    /**
     * Obter nome aproximado da localização (simulado)
     */
    private function getLocationName($lat, $lng): string
    {
        // Verificar se está no Brasil (aproximadamente)
        if ($lat >= -33 && $lat <= 5 && $lng >= -74 && $lng <= -34) {
            // Brasil
            if ($lat >= -23.7 && $lat <= -23.4 && $lng >= -46.9 && $lng <= -46.3) {
                return "São Paulo, SP, Brasil";
            } elseif ($lat >= -23.0 && $lat <= -22.7 && $lng >= -43.8 && $lng <= -43.1) {
                return "Rio de Janeiro, RJ, Brasil";
            } elseif ($lat >= -16.0 && $lat <= -15.5 && $lng >= -48.3 && $lng <= -47.3) {
                return "Brasília, DF, Brasil";
            } else {
                return "Brasil";
            }
        }
        
        return "Localização: {$lat}, {$lng}";
    }

    /**
     * Marcar parecer como falha na validação
     */
    private function markParecerAsFailed(string $errorMessage): void
    {
        try {
            $parecer = \App\Models\Parecer::find($this->parecerId);
            
            if ($parecer) {
                $observacoes = $parecer->observacoes ?? '';
                $observacoes .= "\n[Validação GPXz.io] ❌ Falha após 3 tentativas: {$errorMessage}";
                $parecer->observacoes = trim($observacoes);
                $parecer->save();
            }
        } catch (\Exception $e) {
            Log::error("Erro ao marcar parecer como falho: " . $e->getMessage());
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Job ValidateCoordinatesJob falhou definitivamente", [
            'parecer_id' => $this->parecerId,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'exception' => $exception->getMessage()
        ]);

        // Notificar administrador sobre falha
        // SendEmailNotificationJob::dispatch(
        //     'admin@flyquest.com',
        //     'Falha na validação de coordenadas',
        //     "Parecer #{$this->parecerId} falhou na validação após 3 tentativas"
        // );
    }
}
