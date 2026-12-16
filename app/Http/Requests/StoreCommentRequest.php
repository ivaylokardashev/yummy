<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Any signed-in user, whatever their role, may comment.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * Get the custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => 'Please write a comment before posting.',
            'body.max' => 'Comments can be up to 1,000 characters.',
        ];
    }

    /**
     * Return to the comment form after a validation error.
     */
    protected function getRedirectUrl(): string
    {
        return route('recipes.show', $this->route('recipe')).'#comments';
    }
}
