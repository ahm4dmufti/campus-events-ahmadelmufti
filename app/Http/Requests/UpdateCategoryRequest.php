<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * There is no login, so everyone is allowed to submit.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Rules for renaming a category. The unique check ignores the
     * category being edited, so saving the same name still works.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('categories')->ignore($this->route('category'))],
        ];
    }
}
