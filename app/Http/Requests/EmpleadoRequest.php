<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'primer_apellido' => ['required', 'string', 'max:255'],
            'segundo_apellido' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255',
                Rule::unique('empleados', 'email')
                    ->ignore($this->route('empleado')?->idempleado, 'idempleado')],
            'idcargo' => ['required', 'exists:cargos,idcargo'],
            'idnivel' => ['required', 'exists:niveles,idnivel'],
            'fecha_contratacion' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'email' => 'Escribe un correo válido.',
            'unique' => 'Este correo ya está registrado.',
            'exists' => 'Selecciona una opción válida.',
            'date' => 'Escribe una fecha válida.',
            'image' => 'El archivo debe ser una imagen.',
            'mimes' => 'Usa una imagen JPG, PNG o WEBP.',
            'foto.max' => 'La foto no debe pesar más de 2 MB.',
            'max' => 'El texto es demasiado largo.',
        ];
    }
}