<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FaceRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'face_image' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg',
                'max:5120', // 5MB max
                'dimensions:min_width=300,min_height=300,max_width=4000,max_height=4000'
            ]
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages()
    {
        return [
            'face_image.required' => 'Please select a face image to upload.',
            'face_image.image' => 'The uploaded file must be a valid image.',
            'face_image.mimes' => 'The image must be in JPEG, PNG, or JPG format.',
            'face_image.max' => 'The image size must not exceed 5MB.',
            'face_image.dimensions' => 'The image dimensions must be between 300x300 and 4000x4000 pixels.',
        ];
    }
}