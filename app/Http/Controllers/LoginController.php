<?php

namespace App\Http\Controllers;

use App\Models\admin;
use App\Models\atendente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('login.index');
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
            'email' => 'required|string|max:255',
            'senha' => 'required|string|max:255',
        ]);
        
        if ($atendente = atendente::where('email', $validated['email'])->first()) {
            if (Hash::check($validated['senha'], $atendente->senha)) {
                return redirect()->route('dashboard.index');
            }

        }
        if ($admin = admin::where('email', $validated['email'])->first()) {
            if (Hash::check($validated['senha'], $admin->senha)) {
                return redirect()->route('dashboard.index');
            }

        }
        return redirect()->route('login.index')->withErrors(['email' => 'Credenciais inválidas.']);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(admin $admin)
    {
        //
    }
}
