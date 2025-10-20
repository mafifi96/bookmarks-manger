<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookmarkRequest extends FormRequest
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
            'url' => ['sometimes' ,'url' , 'starts_with:http,https'],
            'title' => ['nullable','string','max:100'],
            'notes' => ['nullable','string' , "max:250"],
            'share_token' => ['nullable','string'],
            'tags' => ['nullable','array'],
            'tags.*' => ['string']
        ];
    }
}
