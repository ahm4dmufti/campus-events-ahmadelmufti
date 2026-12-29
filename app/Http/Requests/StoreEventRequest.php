<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    /**
     * There is no login, so everyone is allowed to submit.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Rules for adding a new event.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'seats' => ['required', 'integer', 'min:1'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }

    /**
     * Friendlier field names for the error messages.
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'category',
        ];
    }
}
