<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHotelReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->role === 'customer';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'hotel_id' => 'required|exists:hotels,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'rating' => 'required|integer|between:1,5',
        ];
    }

    public function messages()
    {
        return [
            'hotel_id.required' => 'Please select a hotel.',
            'hotel_id.exists' => 'The selected hotel does not exist.',
            'title.required' => 'Please enter a title for your review.',
            'content.required' => 'Please write your review.',
            'content.min' => 'Your review must be at least 10 characters long.',
            'rating.required' => 'Please select a rating.',
            'rating.between' => 'Rating must be between 1 and 5 stars.',
        ];
    }
}
