<?php

namespace App\Http\Requests\admin;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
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
            'title'=>'required|string|max:255',
            'image'=>'required|image|mimes:jpeg, jpg, png, gif|max:2048',
            'description'=>'nullable|string',
            'content'=>'required:string'
        ];
    }

    public function messages()
    {
        return [
            'required'=>':attribute: không được để trống',
            'max'=>':attribute: không được vượt quá :max kí tự',
            'image'=>':attribute: upload phải là hình ảnh',
            'mimes'=>':attribute: upload phải là các định dạng như sau: jpeg, jpg, png, gif '
        ];
    }

    public function attributes()
    {
        return [
            'title' => 'tiêu đề',
            'image'=>'Hình ảnh',
            'description'=>'Mô tả',
            'content'=>'Nội dung'
        ];
    }
}
