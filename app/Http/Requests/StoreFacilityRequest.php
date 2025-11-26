<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'svg_icon' => 'required|string',
            'category' => 'required|string|max:255',
            'hotels' => 'required|array|min:1',
            'hotels.*' => 'exists:hotels,id'
        ];
        
    }
    public function messages():array
    {
        return [
            'hotels.required' => 'Please select at least one hotel.',
            'hotels.min' => 'Please select at least one hotel.',
        ];
    }
}
