<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class SignUpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function messages() : array{
        return [
            'name.required' => "El Nombre es obligatorio.",
            'email.required' => 'El Email es obligatorio.',
            'email.email' => 'El Email tiene que tener un formato valido.',
            'email.unique' => 'Este Correo ya esta en uso.',
            'password.required' => 'La Contraseña es obligatoria.',
            'password.confirmed' => 'Las Contraseñas no coinciden.',
            'password.min' => 'La Contraseña debe tener minimo :min caracteres.',
            'password.mixed' => 'La Contraseña debe contener al menos 1 mayuscula y al menos 1 minuscula.',
            'password.symbols' => 'La Contraseña debe contener al menos 1 caracter especial (^@_-.*).',
            'password.numbers' => 'La Contraseña debe contener al menos 1 numero.',
            'password.uncompromised' => 'La Contraseña ha aparecido en filtraciones de datos. Elige una mas segura.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)
                                                        ->mixedCase() 
                                                        ->symbols()
                                                        ->numbers()
                                                        ->uncompromised()
            ],

        ];
    }
}
