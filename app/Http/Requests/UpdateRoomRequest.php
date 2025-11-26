<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'hotel_id'=>['required','integer','exists:hotels,id'],
            'room_number'=>['required','integer','min:1'],
            'room_type'=>['required','string','max:255'],
            'size_m2'=>['required','integer','min:1'],
            'view'=>['required','string','max:255'],
            'max_adult'=>['required','integer','min:1'],
            'max_children'=>['required','integer','min:0'],
            'price'=>['required','integer','min:0'],
            'currency'=>['required','string','max:255'],
            'description'=>['required','string','max:255'],
            'amenities'   => 'required|array',
            'amenities.*' => 'integer|exists:amenities,id',
        ];
    }

    public function messages():array
    {
        return[
            'amenities.required'=>'Please select at least one amenity.',
        ];
    }
}
