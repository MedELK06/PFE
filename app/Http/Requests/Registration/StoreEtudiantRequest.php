<?php

namespace App\Http\Requests\Registration;

use Illuminate\Foundation\Http\FormRequest;

class StoreEtudiantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'nom_util'    => ['required', 'string', 'max:100'],
            'prenom_util' => ['required', 'string', 'max:100'],
            'cne'         => ['required', 'string', 'max:20'],
            'cin'         => ['required', 'string', 'max:15', 'unique:etudiant,cin'],
            'email_util'  => ['required', 'email', 'unique:utilisateur,email_util'],
            'password'    => ['required', 'min:6', 'confirmed'],
        ];
    }
}
