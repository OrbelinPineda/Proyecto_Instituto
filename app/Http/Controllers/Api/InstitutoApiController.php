<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Instituto;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controlador API para la gestión de Institutos.
 *
 * Este controlador maneja todas las operaciones CRUD para el recurso Instituto
 * a través de endpoints RESTful, retornando respuestas en formato JSON.
 *
 * @package App\Http\Controllers\Api
 */
class InstitutoApiController extends Controller
{
    /**
     * Obtiene el listado completo de institutos.
     *
     * Retorna todos los institutos registrados en el sistema.
     *
     * @return JsonResponse Colección de institutos en formato JSON
     *
     * @example GET /api/institutos
     * @response 200 [{"id": 1, "clave_centro_seit": "INST001", ...}]
     */
    public function index(): JsonResponse
    {
        $institutos = Instituto::all();
        return response()->json($institutos);
    }

    /**
     * Almacena un nuevo instituto en la base de datos.
     *
     * Valida los datos recibidos y crea un nuevo registro de instituto.
     *
     * @param Request $request Datos de la petición HTTP
     *
     * @return JsonResponse Instituto creado con código 201
     *
     * @throws \Illuminate\Validation\ValidationException Si la validación falla
     *
     * @example POST /api/institutos
     * @body {
     *     "id": 1,
     *     "clave_centro_seit": "INST001",
     *     "rfc_director": "AAAA000000AAA",
     *     "rfc_subadmvo": "BBBB000000BBB",
     *     "rfc_subacademico": "CCCC000000CCC",
     *     "rfc_subplaneacion": "DDDD000000DDD",
     *     "rfc_jrechum": "EEEE000000EEE",
     *     "rfc_jescolares": "FFFF000000FFF",
     *     "director_per_seit": "Director SEIT",
     *     "firma_per_seit": "Firma SEIT",
     *     "director_dgit": "Director DGIT",
     *     "firma_dgit": "Firma DGIT"
     * }
     * @response 201 {"id": 1, "clave_centro_seit": "INST001", ...}
     * @response 422 {"message": "The given data was invalid.", "errors": {...}}
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([


        'id' => 'required|unique:institutos',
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

        $instituto = Instituto::create($request->all());
    return response()->json([
        'message' => 'Instituto creado exitosamente',
        'data' => $instituto
    ], 201);
    }

    /**
     * Muestra los detalles de un instituto específico.
     *
     * Busca y retorna un instituto por su identificador único.
     *
     * @param string $id Identificador único del instituto
     *
     * @return JsonResponse Datos del instituto o mensaje de error
     *
     * @example GET /api/institutos/{id}
     * @response 200 {"id": 1, "clave_centro_seit": "INST001", ...}
     * @response 404 {"error": "Instituto no encontrado"}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $instituto = Instituto::findOrFail($id);
            return response()->json($instituto);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Instituto no encontrado'], 404);
        }
    }

    /**
     * Actualiza los datos de un instituto existente.
     *
     * Valida los datos recibidos y actualiza el registro del instituto.
     * La validación de unicidad excluye el registro actual.
     *
     * @param Request $request Datos de la petición HTTP con los campos a actualizar
     * @param string $id Identificador único del instituto
     *
     * @return JsonResponse Instituto actualizado
     *
     * @throws \Illuminate\Validation\ValidationException Si la validación falla
     * @throws ModelNotFoundException Si el instituto no existe
     *
     * @example PUT/PATCH /api/institutos/{id}
     * @body {
     *     "id": 1,
     *     "clave_centro_seit": "INST001",
     *     "rfc_director": "AAAA000000AAA",
     *     "rfc_subadmvo": "BBBB000000BBB",
     *     "rfc_subacademico": "CCCC000000CCC",
     *     "rfc_subplaneacion": "DDDD000000DDD",
     *     "rfc_jrechum": "EEEE000000EEE",
     *     "rfc_jescolares": "FFFF000000FFF",
     *     "director_per_seit": "Director SEIT Actualizado",
     *     "firma_per_seit": "Firma SEIT Actualizada",
     *     "director_dgit": "Director DGIT Actualizado",
     *     "firma_dgit": "Firma DGIT Actualizada"
     * }
     * @response 200 {"id": 1, "clave_centro_seit": "INST001", ...}
     * @response 404 {"message": "No query results for model [App\\Models\\Instituto]"}
     * @response 422 {"message": "The given data was invalid.", "errors": {...}}
     */
    public function update(Request $request, string $id): JsonResponse
    {
         $validated = $request->validate([
            'clave_centro_seit' => 'nullable|string',
            'rfc_director' => 'nullable|string',
            'rfc_subdmvo' => 'nullable|string',
            'rfc_subacademico' => 'nullable|string',
            'rfc_subplaneacion' => 'nullable|string',
            'rfc_jrechum' => 'nullable|string',
            'rfc_jescolares' => 'nullable|string',
            'director_per_seit' => 'nullable',
            'firma_per_seit' => 'nullable',
            'director_dsit' => 'nullable',
            'firma_dsit' => 'nullable',
        ], );

        $instituto = Instituto::findOrFail($id);
        $instituto->update($request->all());
        return response()->json($instituto);
    }

    /**
     * Elimina un instituto del sistema.
     *
     * Busca el instituto por su identificador y lo elimina permanentemente.
     *
     * @param string $id Identificador único del instituto
     *
     * @return JsonResponse Respuesta vacía con código 204 (No Content)
     *
     * @throws ModelNotFoundException Si el instituto no existe
     *
     * @example DELETE /api/institutos/{id}
     * @response 204 (Sin contenido)
     * @response 404 {"message": "No query results for model [App\\Models\\Instituto]"}
     */
    public function destroy(string $id): JsonResponse
    {
        Instituto::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
