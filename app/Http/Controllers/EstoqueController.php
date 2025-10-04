<?php

namespace App\Http\Controllers;

use App\Models\Estoque;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EstoqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estoques = Estoque::all();
        return response()->json($estoques, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomeprod' => 'required|string|max:255',
            'marcaprod' => 'required|string|max:255',
            'descprod' => 'nullable|string',
            'qtdprod' => 'required|integer|min:0',
            'dtentradaprod' => 'required|date',
            'dtsaidaprod' => 'nullable|date',
        ]);

        $estoque = Estoque::create($validated);
        return response()->json($estoque, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $estoque = Estoque::find($id);

        if (!$estoque) {
            return response()->json(['message' => 'Produto não encontrado'], Response::HTTP_NOT_FOUND);
        }

        return response()->json($estoque, Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $estoque = Estoque::find($id);

        if (!$estoque) {
            return response()->json(['message' => 'Produto não encontrado'], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'nomeprod' => 'sometimes|required|string|max:255',
            'marcaprod' => 'sometimes|required|string|max:255',
            'descprod' => 'nullable|string',
            'qtdprod' => 'sometimes|required|integer|min:0',
            'dtentradaprod' => 'sometimes|required|date',
            'dtsaidaprod' => 'nullable|date',
        ]);

        $estoque->update($validated);
        return response()->json($estoque, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $estoque = Estoque::find($id);

        if (!$estoque) {
            return response()->json(['message' => 'Produto não encontrado'], Response::HTTP_NOT_FOUND);
        }

        $estoque->delete();
        return response()->json(['message' => 'Produto excluído com sucesso'], Response::HTTP_OK);
    }
}
