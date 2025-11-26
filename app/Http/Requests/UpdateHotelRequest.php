<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHotelRequest extends FormRequest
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
            'name'=>['required','string','max:255'],
            'location'=>['required','string','max:255'],
            'check_in_time'=>['required','string','max:255'],
            'check_out_time'=>['required','string','max:255'],
            'description'=>['required','string','max:1000'],
            'rating'=>['required','string','max:255'],
        ];
    }
}
