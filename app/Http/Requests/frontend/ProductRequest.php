<?php

namespace App\Http\Requests\frontend;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
        $rules = [
            'name'=>'required|string|max:255',
            'price'=>'required',
            'category'=> 'required',
            'brand' => 'required',
            'status'=>'required',
            'image' => 'required', 
            'image.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
        if ($this->route()->getName() == 'product.store') {
            $rules['image'] = 'required';
        } else {
            $rules['image'] = 'nullable';
        }

        return $rules;
    }

    public function messages(){
        return [
            'required' => ':attribute: không được để trống',
            'max' => ':attribute: không được vượt quá :max kí tự',
            'image.required' => 'Bạn phải chọn ít nhất một ảnh',
            'image.*.image' => 'Mỗi file phải là ảnh hợp lệ',
            'image.*.mimes' => 'Ảnh phải có định dạng jpeg, png, jpg, gif',
            'mimes' => ':attribute: :hình ảnh upload lên phải là các định dạng sau: jpeg, png, jpg',
            'image.max' => ':attribute: Hình ảnh upload lên vượt qua kích thước cho phép :max'
        ];
    }

    public function attributes(){
        return [
            'name'=> 'Tên',
            'price' => 'Giá',
            'category' => 'Danh mục',
            'brand' => 'Thương hiệu',
            'status' => 'Trạng thái',
            'image' => 'Ảnh sản phẩm'
        ]; 
    }
}
