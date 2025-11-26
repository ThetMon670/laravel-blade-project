<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHotelReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'rating' => 'required|integer|between:1,5',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Please enter a title for the review.',
            'content.required' => 'Please write the review content.',
            'content.min' => 'Review content must be at least 10 characters long.',
            'rating.required' => 'Please select a rating.',
            'rating.between' => 'Rating must be between 1 and 5 stars.',
        ];
    }
}
