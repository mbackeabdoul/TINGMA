<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $telephoneTape = (string)$this->telephone;
        $telephoneSansEspaces = str_replace(' ', '', $telephoneTape);
        $this->merge(['telephone' => $telephoneSansEspaces]);
    }

    public function rules(): array
    {
        return [
            'nom_complet' => 'required|min:3',
            'telephone' => 'required|regex:/^\+2217\d{8}$/|unique:users,telephone',
            'pin' => 'required|digits:4',        ];
    }

    public function messages(): array
    {
        return [
            'nom_complet.required' => 'Le nom complet est obligatoire.',
            'nom_complet.min' => 'Le nom complet doit contenir au moins 3 caracteres.',
            'telephone.required' => 'Numéro de téléphone invalide.',
            'telephone.regex' => 'Numéro de téléphone invalide.',
            'telephone.unique' => 'Ce numéro est déjà utilisé.',
           'pin.required' => 'Le mot de passe est obligatoire.',
            'pin.digits_between' => 'Le mot de passe doit contenir 4 chiffres.',
        ];
    }
}