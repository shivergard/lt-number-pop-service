<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PushNumberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number' => 
                [
                    'required', 
                    'integer', 
                    'min:0'
                ],
        ];
    }
}