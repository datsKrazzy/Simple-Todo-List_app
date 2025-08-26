<?php

namespace App\Http\Requests\Todolist;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTodoListRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'is_completed' => ['required', 'boolean'],
        ];
    }

    public function messages(): array{
        return [
            'title.required' => 'the title field is required',
            'title.string' => 'Title must be a string',
            'title.max' => 'Title may not be greater than 250 character',
            'description.string' => 'The description must be a string', 
            'description.max' => 'The description may not be greater than 1000 characters',
        ];
    }
}
