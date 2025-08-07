<?php

namespace App\Http\Requests\frontend;

use Illuminate\Foundation\Http\FormRequest;

class MemberLoginRequest extends FormRequest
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
            'email'=>'required|email',
            'password' => 'required|string|min:8'
        ];
    }

    public function messages(){
        return [
            'required' => ':attribute: không được để trống',
            'min' => ':attribute: tối thiếu là :min kí tự',
            'email.email' => ':attribute: :email sai định dạng'
        ];
    }

    public function attributes(){
        return [
            'email' => 'Email',
            'password' => 'Mật khẩu'
        ]; 
    }
}
