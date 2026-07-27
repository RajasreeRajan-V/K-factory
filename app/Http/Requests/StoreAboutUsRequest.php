<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAboutUsRequest extends FormRequest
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
            'tagline1' => 'required|string|max:255',
            'tagline2' => 'required|string|max:255',
            'title1'   => 'required|string|max:255',
            'title2'   => 'required|string|max:255',
            'desc'   => 'required|string',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
