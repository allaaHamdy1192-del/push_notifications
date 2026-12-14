<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVideoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video'       => ['required', 'file', 'mimetypes:video/mp4,video/quicktime,video/webm', 'max:512000'], // KB (~500MB)
            'thumbnail'   => ['nullable', 'image', 'max:2048'],
        ];
    }


}
