<?php

namespace App\Http\Controllers;

use App\Models\aluguel;
use App\Models\admin;
use App\Models\atendente;
use App\Models\carros;
use Illuminate\Http\Request;

class aluguelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.aluguel');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'data_inicio'      => ['required', 'date'],
            'data_fim'         => ['required', 'date', 'after_or_equal:data_inicio'],
            'data_agendamento' => ['required', 'date'],
            'nome_cliente'     => ['required', 'string', 'max:255'],
            'carro_id'         => ['required', 'exists:carros,id'],
        ]);

        $validated['status'] = 'Ativo';
        aluguel::create($validated);

        $carro = carros::findOrFail($validated['carro_id']);
        $carro->status = 'Agendado';
        $carro->save();

        return redirect()->route('dashboard.index');
    }

    public function concluir(aluguel $aluguel)
    {
        $carro = carros::findOrFail($aluguel->carro_id);
        $carro->status = 'Disponivel';
        $carro->save();

        $aluguel->status = 'Concluido';
        $aluguel->save();

        return redirect()->route('dashboard.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(aluguel $aluguel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(aluguel $aluguel)
    {
        

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, aluguel $aluguel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(aluguel $aluguel)
    {
        //
    }
}
