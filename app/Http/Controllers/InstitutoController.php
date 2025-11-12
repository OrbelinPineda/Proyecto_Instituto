<?php

namespace App\Http\Controllers;

use App\Models\instituto;
use Illuminate\Http\Request;

class InstitutoController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
               
        $instituto = Instituto::orderBy('rfc_director')->get();
        
        // Retornar la vista con los datos
        return view('institutos.index', compact('instituto'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('institutos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
// Validar los datos del formulario
        $validatedData = $request->validate([
            'id' => 'string|max:255|unique:institutos,id',
            'clave_centro_seit' => 'string|max:10',
            'rfc_director' => 'string|max:13',
            'rfc_subadmvo' => 'string|max:13',
            'rfc_subacademico' => 'string|max:13',
            'rfc_subplaneacion' => 'string|max:13',
            'rfc_jrechum' => 'string|max:13',
            'rfc_jescolares' => 'string|max:13',
            'director_per_seit' => 'string|max:80',
            'firma_per_seit' => 'string|max:50',
            'director_dgit' => 'string|max:80',
            'firma_dgit' => 'string|max:50',

        ], [
            // Mensajes personalizados
            'id.required' => 'El id del instituto es obligatoria',
            'clave_centro_seit.required' => 'La clave del centro es obligatoria',
            'rfc_director.required' => 'El rfc director es obligatorio',
            'rfc_subadmvo.required' => 'El rfc subadministrativo es obligatorio',
            'rfc_subacademico.required' => 'El rfc subacademico es obligatorio',
            'rfc_subplaneacion.required' => 'El rfc subplaneacion es obligatorio',
            'rfc_jrechum.required' => 'Este rfc es obligatorio',
            'rfc_jescolares.required' => 'Este rfc es obligatorio',
            'director_per_seit.required' => 'Este campo es obligatorio',
            'firma_per_seit.required' => 'Este campo es obligatorio',
            'director_dgit.required' => 'Este campo es obligatorio',
            'firma_dgit.required' => 'Este campo es obligatorio',
        ]);

try {
            // Crear la nueva aseguradora
            instituto::create($validatedData);

            // Redireccionar con mensaje de éxito
            return redirect()
                ->route('institutos.index')
                ->with('success', 'Instituto creado exitosamente');
                
        } catch (\Exception $e) {
            // Redireccionar con mensaje de error
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al crear el: ' . $e->getMessage());
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(instituto $instituto)
    {
        return view('institutos.show', compact('instituto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(instituto $instituto)
    {
        return view('institutos.edit', compact('instituto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, instituto $instituto)
    {
        // Validar los datos del formulario
    $validatedData = $request->validate([
        'id' => 'string|max:255|unique:institutos,id,' . $instituto->id . ',id',
        'clave_centro_seit' => 'string|max:10',
        'rfc_director' => 'string|max:13',
        'rfc_subadmvo' => 'string|max:13',
        'rfc_subacademico' => 'string|max:13',
        'rfc_subplaneacion' => 'string|max:13',
        'rfc_jrechum' => 'string|max:13',
        'rfc_jescolares' => 'string|max:13',
        'director_per_seit' => 'string|max:80',
        'firma_per_seit' => 'string|max:50',
        'director_dgit' => 'string|max:80',
        'firma_dgit' => 'string|max:50',
    ], [
        // Mensajes personalizados
        'id.required' => 'El id del instituto es obligatorio',
        'id.unique' => 'Este id ya está en uso',
        'clave_centro_seit.required' => 'La clave del centro es obligatoria',
        'rfc_director.required' => 'El rfc director es obligatorio',
        'rfc_subadmvo.required' => 'El rfc subadministrativo es obligatorio',
        'rfc_subacademico.required' => 'El rfc subacademico es obligatorio',
        'rfc_subplaneacion.required' => 'El rfc subplaneacion es obligatorio',
        'rfc_jrechum.required' => 'Este rfc es obligatorio',
        'rfc_jescolares.required' => 'Este rfc es obligatorio',
        'director_per_seit.required' => 'Este campo es obligatorio',
        'firma_per_seit.required' => 'Este campo es obligatorio',
        'director_dgit.required' => 'Este campo es obligatorio',
        'firma_dgit.required' => 'Este campo es obligatorio',
    ]);

    try {
        // Actualizar el instituto
        $instituto->update($validatedData);

        // Redireccionar con mensaje de éxito
        return redirect()
            ->route('institutos.index')
            ->with('success', 'Instituto actualizado exitosamente');
            
    } catch (\Exception $e) {
        // Redireccionar con mensaje de error
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Error al actualizar el instituto: ' . $e->getMessage());
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(instituto $instituto)
    {
         try {
        // Eliminar el instituto
        $instituto->delete();

        // Redireccionar con mensaje de éxito
        return redirect()
            ->route('institutos.index')
            ->with('success', 'Instituto eliminado exitosamente');
            
    } catch (\Exception $e) {
        // Redireccionar con mensaje de error
        return redirect()
            ->back()
            ->with('error', 'Error al eliminar el instituto: ' . $e->getMessage());
    }
    }
}

