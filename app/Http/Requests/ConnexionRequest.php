<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConnexionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $telephoneTape = (string) $this->telephone;
        $telephoneSansEspaces = str_replace(' ', '', $telephoneTape);

        $this->merge(['telephone' => $telephoneSansEspaces]);
    }

    public function rules(): array
    {
        return [
            'telephone' => 'required|regex:/^\+2217\d{8}$/',
            'pin' => 'required|digits:4',
        ];
    }

    public function messages(): array
    {
        return [
            'telephone.required' => 'Numéro de téléphone invalide.',
            'telephone.regex' => 'Numéro de téléphone invalide.',
            'pin.required' => 'Entrez votre PIN.',
            'pin.digits' => 'Le PIN doit contenir 4 chiffres.',

        ];
    }
}