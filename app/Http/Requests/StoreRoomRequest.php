<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_number' => 'required|unique:rooms,room_number|max:10',
            'type'        => 'required|in:Standard,Deluxe,VIP',
            'price'       => 'required|numeric|min:100000',
            'capacity'    => 'required|integer|min:1|max:10',
            'description' => 'required|min:10',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'room_number.required' => 'Số phòng không được để trống.',
            'room_number.unique'   => 'Số phòng này đã tồn tại trong hệ thống.',
            'type.required'        => 'Vui lòng chọn loại phòng.',
            'type.in'              => 'Loại phòng không hợp lệ.',
            'price.required'       => 'Giá phòng là bắt buộc.',
            'price.numeric'        => 'Giá phòng phải là một con số.',
            'price.min'            => 'Giá phòng tối thiểu là 100,000 VNĐ.',
            'capacity.required'    => 'Sức chứa không được để trống.',
            'capacity.integer'     => 'Sức chứa phải là số nguyên.',
            'capacity.min'         => 'Sức chứa tối thiểu là 1 người.',
            'description.required' => 'Vui lòng nhập mô tả chi tiết phòng.',
            'description.min'      => 'Mô tả phải có ít nhất 10 ký tự.',
            'image.image'          => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes'          => 'Ảnh phải có định dạng: jpeg, png, jpg.',
            'image.max'            => 'Dung lượng ảnh không được vượt quá 2MB.',
        ];
    }
}