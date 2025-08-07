<?php

namespace App\Http\Requests\frontend;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name'=>'required|string|max:255',
            'email'=>'required|email',
            'address'=> 'required',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
            'phone'=>'required|max:10',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];
    }

    public function messages(){
        return [
            'required' => ':attribute: không được để trống',
            'max' => ':attribute: không được vượt quá :max kí tự',
            'comfirmed' => ':attribute: không khớp với mật khẩu',
            'min' => ':attribute: tối thiếu là :min kí tự',
            'email.email' => ':attribute: :email sai định dạng',
            'image' => ':attribute: :hình ảnh upload lên phải là hình ảnh',
            'mimes' => ':attribute: :hình ảnh upload lên phải là các định dạng sau: jpeg, png, jpg',
            'avatar.max' => ':attribute: Hình ảnh upload lên vượt qua kích thước cho phép :max'
        ];
    }

    public function attributes(){
        return [
            'name'=> 'Tên',
            'email' => 'Email',
            'country' => 'Tỉnh',
            'address' => 'Địa chỉ',
            'password' => 'Mật khẩu',
            'password_confirmation' => 'Xác nhận mật khẩu',
            'phone'=>'Số điện thoại',
            'avatar' => 'Ảnh đại diện'
        ]; 
    }
}
