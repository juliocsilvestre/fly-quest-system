<?php

namespace App\Http\Controllers;

use App\Models\Parecer;
use Illuminate\Http\Request;

class ParecerController extends Controller
{
    public function index()
    {
        $pareceres = Parecer::with(['user', 'area'])->get();
        return response()->json($pareceres);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required|exists:users,id',
            'area_id' => 'nullable|exists:areas,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'status' => 'nullable|in:pendente,em_analise,aprovado,rejeitado',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'observacoes' => 'nullable|string',
        ]);

        $parecer = Parecer::create($request->all());
        return response()->json($parecer->load(['user', 'area']), 201);
    }

    public function show($id)
    {
        $parecer = Parecer::with(['user', 'area'])->findOrFail($id);
        return response()->json($parecer);
    }

    public function update(Request $request, $id)
    {
        $parecer = Parecer::findOrFail($id);
        $parecer->update($request->all());
        return response()->json($parecer->load(['user', 'area']));
    }

    public function destroy($id)
    {
        $parecer = Parecer::findOrFail($id);
        $parecer->delete();
        return response()->json(['message' => 'Parecer deletado com sucesso']);
    }
}
