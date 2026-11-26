<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Servico;

class ServicoController extends Controller
{
    //Lista todos os serviços
    public function index(): JsonResponse
    {
        // 1 - consultar todos os serviços
        $servicos = Servico::where('status_servico_ancora', 'ATIVO')
        ->orderBy('titulo_servico_ancora', 'asc')
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'Serviços encontrados com sucesso',
            'total' => $servicos->count(),
            'data' => $servicos
        ], 200);
    }
}
