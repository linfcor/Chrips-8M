<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\Bulo;
use App\Models\User;

class BuloController extends Controller
{

    use AuthorizesRequests;
    
    /**
     * Display a listing of the resource.
     */
      public function index(){
        $bulos = Bulo::with('user')
        ->latest()
        ->get();

        return view('home', ['bulos' => $bulos]);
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
            $validados = $request->validate([
            'texto_bulo' => 'required|string|max:255',
            'texto_desmentido' => 'required|string|max:255',
        ], [
            'texto_bulo.required' => 'El texto del bulo es obligatorio.',
            'texto_bulo.max' => 'El texto del bulo debe tener 255 caracteres o menos.',
            'texto_desmentido.required' => 'La explicación/desmentido es obligatoria.',
            'texto_desmentido.max' => 'La explicación debe tener 255 caracteres o menos.',
        ]);

        auth()->user()->bulos()->create([
            'texto_bulo' => $validados['texto_bulo'],
            'texto_desmentido' => $validados['texto_desmentido'],
        ]);

        return redirect('/')->with('exito', 'Publicado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bulo $bulo)
    {
        $this->authorize('update', $bulo);
        return view('editar-bulo', compact('bulo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bulo $bulo)
    {
        $this->authorize('update', $bulo);

         $validated = $request->validate([
            'texto_bulo' => 'required|string|max:255',
            'texto_desmentido' => 'required|string|max:255',
        ]);

        $bulo->update($validated);

        return redirect('/');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bulo $bulo)
    {
        $this->authorize('delete', $bulo);
        $bulo->delete();
        return redirect('/');
    }
}
