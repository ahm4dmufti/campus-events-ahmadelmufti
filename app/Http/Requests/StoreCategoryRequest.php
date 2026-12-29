<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    /**
     * There is no login, so everyone is allowed to submit.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Rules for adding a new category.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', 'unique:categories'],
        ];
    }
}
