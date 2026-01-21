<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::all();
        return response()->json($areas);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nome' => 'required|string|max:255',
            'tipo' => 'required|in:restricao,seguranca,zona',
            'geojson' => 'nullable',
            'cor_exibicao' => 'nullable|string|max:7',
            'descricao' => 'nullable|string',
        ]);

        $data = $request->all();
        
        // Se não tem geojson, cria um ponto padrão em Fortaleza
        if (empty($data['geojson'])) {
            $data['geojson'] = json_encode([
                'type' => 'Point',
                'coordinates' => [-38.5434, -3.7327] // Centro de Fortaleza
            ]);
        }

        $area = Area::create($data);
        return response()->json($area, 201);
    }

    public function show($id)
    {
        $area = Area::findOrFail($id);
        return response()->json($area);
    }

    public function update(Request $request, $id)
    {
        $area = Area::findOrFail($id);
        $area->update($request->all());
        return response()->json($area);
    }

    public function destroy($id)
    {
        $area = Area::findOrFail($id);
        
        // Desassociar pareceres antes de deletar a área
        $area->pareceres()->update(['area_id' => null]);
        
        $area->delete();
        return response()->json(['message' => 'Área deletada com sucesso']);
    }
}
