<?php

namespace App\Http\Requests\admin;

use Illuminate\Foundation\Http\FormRequest;

class CountryRequest extends FormRequest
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
        return [
            'name_country'=>'required|string|max:50'
        ];
    }
    public function messages()
    {
        return [
            'required'=>':attribute: không được để trống',
            'max'=>':attribute: không được vượt quá :max kí tự'
        ];
    }

    public function attributes()
    {
        return [
            'name_country'=>'Tên tỉnh'
        ];
    }
}