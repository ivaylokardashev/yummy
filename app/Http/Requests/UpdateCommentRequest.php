<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    /**
     * Keep edit errors apart from the new-comment form on the same page.
     *
     * @var string
     */
    protected $errorBag = 'updateComment';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('comment')) ?? false;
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
     * Return to the comment's edit form after a validation error.
     */
    protected function getRedirectUrl(): string
    {
        $comment = $this->route('comment');

        return route('recipes.show', ['recipe' => $comment->recipe_id, 'edit_comment' => $comment->id]).'#comment-'.$comment->id;
    }
}
