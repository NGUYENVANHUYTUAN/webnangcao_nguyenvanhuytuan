<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestaurantRequest extends FormRequest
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
            'name' => 'required|min:5|max:30',
            'description' => 'required',
            'price' => 'required|numeric|min:1000',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url' => 'nullable|string',
            'category_id' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên món ăn không được để trống.',
            'name.min' => 'Tên món ăn phải có ít nhất 5 ký tự.',
            'name.max' => 'Tên món ăn không được quá 30 ký tự.',
            'description.required' => 'Mô tả không được để trống.',
            'price.required' => 'Giá không được để trống.',
            'price.numeric' => 'Giá phải là số.',
            'price.min' => 'Giá phải lớn hơn 1000.',
            'image_file.image' => 'Tệp tải lên phải là định dạng ảnh.',
            'image_file.max' => 'Kích thước ảnh tối đa là 2MB.',
            'category_id.required' => 'Vui lòng chọn danh mục.'
        ];
    }
}
