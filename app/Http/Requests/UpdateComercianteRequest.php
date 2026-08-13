<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateComercianteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('comerciante') ?? $this->route('id');
        return [
            'nombres'   => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni'       => 'required|string|max:8|unique:comerciantes,dni,' . $id,
            'telefono'  => 'required|string|max:15',
            'direccion' => 'required|string|max:150',
            'documento_sanitario' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ];
    }
}
