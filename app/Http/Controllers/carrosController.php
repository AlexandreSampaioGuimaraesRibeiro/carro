<?php

namespace App\Http\Controllers;

use App\Models\carros;
use Illuminate\Http\Request;

class carrosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.index');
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
        $validated= $request->validate([
            'modelo'=> ['required','string','max:255'],
            'placa'=> ['required','string','regex:/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/'],
            'marca'=> ['required','string','max:255'],
            'ano'=>['required', 'integer', 'min:1900', 'max:' . date('Y')],
        ]);
        $validated['status']='Disponivel';
        carros::create($validated);
        return redirect()->route('dashboard.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(carros $carros)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(carros $carros)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, carros $carros)
    {
        $validated = $request->validate([
            'modelo' => ['required', 'string', 'max:255'],
            'placa'  => ['required', 'string', 'regex:/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/'],
            'marca'  => ['required', 'string', 'max:255'],
            'ano'    => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
        ]);

        
        $carros->update($validated); 
        return redirect()->route('dashboard.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(carros $carros)
    {
        $carros->delete();
        return redirect()->route('dashboard.index');
    }
}
