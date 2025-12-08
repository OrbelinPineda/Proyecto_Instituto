<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Recurso API para el modelo Instituto.
 *
 * Este recurso transforma el modelo Instituto en un formato JSON estructurado
 * para las respuestas de la API, controlando qué campos se exponen y cómo se formatean.
 *
 * @package App\Http\Resources
 */
class InstitutoResource extends JsonResource
{
    /**
     * Transforma el recurso en un array.
     *
     * Convierte la instancia del modelo Instituto en una representación
     * de array estructurado para la respuesta JSON de la API.
     *
     * @param Request $request Instancia de la petición HTTP
     *
     * @return array<string, mixed> Array asociativo con los datos del instituto
     *
     * @example
     * {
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
     *     "firma_dgit": "Firma DGIT",
     *     "created_at": "2025-01-15 10:30:00",
     *     "updated_at": "2025-01-15 10:30:00"
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'clave_centro_seit' => $this->clave_centro_seit,
            'rfc_director' => $this->rfc_director,
            'rfc_subadmvo' => $this->rfc_subadmvo,
            'rfc_subacademico' => $this->rfc_subacademico,
            'rfc_subplaneacion' => $this->rfc_subplaneacion,
            'rfc_jrechum' => $this->rfc_jrechum,
            'rfc_jescolares' => $this->rfc_jescolares,
            'director_per_seit' => $this->director_per_seit,
            'firma_per_seit' => $this->firma_per_seit,
            'director_dgit' => $this->director_dgit,
            'firma_dgit' => $this->firma_dgit,
            //'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            //'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
