<?php

namespace App\Http\Controllers;

use App\Models\Result;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        // Busca os 10 melhores resultados
        // Critério: Maior pontuação (score desc) e Menor tempo (time_taken asc)
        $ranking = Result::with('user') // Traz o nome do usuário junto
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->limit(10)
            ->get();

        return response()->json($ranking);
    }

    // Função para salvar o resultado (vamos usar na próxima etapa)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'score' => 'required|integer',
            'total_questions' => 'required|integer',
            'time_taken' => 'required|integer',
        ]);

        $result = $request->user()->results()->create($validated);

        return response()->json($result, 201);
    }
}