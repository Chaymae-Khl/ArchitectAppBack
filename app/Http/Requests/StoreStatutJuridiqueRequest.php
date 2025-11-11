<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStatutJuridiqueRequest extends FormRequest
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
   public function rules()
    {
        return [
            'StatusJuriName' => 'required|string|max:255',
            'maitres_ouvrages' => 'nullable|array',
            'maitres_ouvrages.*.MaitreOuvrageName' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'StatusJuriName.required' => 'The status juridique name is required',
            'maitres_ouvrages.*.MaitreOuvrageName.required' => 'Each maitre ouvrage must have a name',
        ];
    }
}
