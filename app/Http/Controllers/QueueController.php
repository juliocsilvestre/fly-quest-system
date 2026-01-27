<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessParecerJob;
use App\Jobs\SendEmailNotificationJob;
use App\Jobs\GenerateReportJob;
use App\Jobs\ValidateCoordinatesJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Controller para gerenciar filas e jobs
 */
class QueueController extends Controller
{
    /**
     * Adicionar job de processamento de parecer na fila
     * 
     * POST /api/queue/process-parecer
     * Body: { "parecer_id": 1, "auto_aprovar": true }
     */
    public function processarParecer(Request $request)
    {
        $this->validate($request, [
            'parecer_id' => 'required|integer',
            'auto_aprovar' => 'boolean'
        ]);

        $parecerId = $request->input('parecer_id');
        $dados = [
            'auto_aprovar' => $request->input('auto_aprovar', false)
        ];

        // Adicionar job na fila padrão
        dispatch(new ProcessParecerJob($parecerId, $dados));

        return response()->json([
            'success' => true,
            'message' => 'Parecer adicionado à fila de processamento',
            'parecer_id' => $parecerId
        ]);
    }

    /**
     * Enviar notificação por email (assíncrono)
     * 
     * POST /api/queue/send-email
     * Body: { "email": "user@example.com", "assunto": "Teste", "mensagem": "Olá" }
     */
    public function enviarEmail(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'assunto' => 'required|string|max:255',
            'mensagem' => 'required|string'
        ]);

        dispatch(new SendEmailNotificationJob(
            $request->input('email'),
            $request->input('assunto'),
            $request->input('mensagem')
        ));

        return response()->json([
            'success' => true,
            'message' => 'Email adicionado à fila de envio'
        ]);
    }

    /**
     * Gerar relatório pesado (assíncrono)
     * 
     * POST /api/queue/generate-report
     * Body: { "tipo": "pareceres", "filtros": { "status": "aprovado" } }
     */
    public function gerarRelatorio(Request $request)
    {
        $this->validate($request, [
            'tipo' => 'required|string|in:pareceres,areas',
            'filtros' => 'array'
        ]);

        $tipo = $request->input('tipo');
        $filtros = $request->input('filtros', []);

        // Adicionar na fila específica de relatórios com delay de 5 segundos
        $job = (new GenerateReportJob($tipo, $filtros))
            ->onQueue('reports')
            ->delay(now()->addSeconds(5));
        dispatch($job);

        return response()->json([
            'success' => true,
            'message' => 'Relatório adicionado à fila de geração',
            'tipo' => $tipo
        ]);
    }

    /**
     * Processar múltiplos pareceres em lote
     * 
     * POST /api/queue/batch-process
     * Body: { "parecer_ids": [1, 2, 3, 4, 5] }
     */
    public function processarEmLote(Request $request)
    {
        $this->validate($request, [
            'parecer_ids' => 'required|array|min:1',
            'parecer_ids.*' => 'integer'
        ]);

        $parecerIds = $request->input('parecer_ids');
        $jobsAdicionados = 0;

        foreach ($parecerIds as $index => $parecerId) {
            // Adicionar cada job com delay progressivo para não sobrecarregar
            $job = (new ProcessParecerJob($parecerId, []))
                ->delay(now()->addSeconds($index * 2));
            dispatch($job);
            
            $jobsAdicionados++;
        }

        return response()->json([
            'success' => true,
            'message' => "{$jobsAdicionados} pareceres adicionados à fila",
            'total' => $jobsAdicionados
        ]);
    }

    /**
     * Validar coordenadas geográficas com GPXz.io
     * 
     * POST /api/queue/validate-coordinates
     * Body: { "parecer_id": 1, "latitude": -23.5505, "longitude": -46.6333 }
     */
    public function validarCoordenadas(Request $request)
    {
        $this->validate($request, [
            'parecer_id' => 'required|integer',
            'latitude' => 'required|numeric|min:-90|max:90',
            'longitude' => 'required|numeric|min:-180|max:180'
        ]);

        $parecerId = $request->input('parecer_id');
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        // Adicionar job de validação na fila
        dispatch(new ValidateCoordinatesJob($parecerId, $latitude, $longitude));

        return response()->json([
            'success' => true,
            'message' => 'Validação de coordenadas adicionada à fila',
            'parecer_id' => $parecerId,
            'coordenadas' => [
                'latitude' => $latitude,
                'longitude' => $longitude
            ]
        ]);
    }

    /**
     * Obter estatísticas da fila
     * 
     * GET /api/queue/stats
     */
    public function estatisticas()
    {
        try {
            $stats = [
                'jobs_pendentes' => \DB::table('jobs')->count(),
                'jobs_falhados' => \DB::table('failed_jobs')->count(),
                'filas' => [
                    'default' => \DB::table('jobs')->where('queue', 'default')->count(),
                    'reports' => \DB::table('jobs')->where('queue', 'reports')->count(),
                ]
            ];

            // Últimos jobs falhados
            $ultimosFalhas = \DB::table('failed_jobs')
                ->select('queue', 'failed_at', 'exception')
                ->orderBy('failed_at', 'desc')
                ->limit(5)
                ->get();

            return response()->json([
                'success' => true,
                'stats' => $stats,
                'ultimas_falhas' => $ultimosFalhas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter estatísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Limpar jobs falhados
     * 
     * DELETE /api/queue/clear-failed
     */
    public function limparFalhados()
    {
        try {
            $deletados = \DB::table('failed_jobs')->delete();

            return response()->json([
                'success' => true,
                'message' => "{$deletados} jobs falhados removidos"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao limpar jobs falhados: ' . $e->getMessage()
            ], 500);
        }
    }
}
