<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
            'title' => 'required|string|max:255|unique:tasks,title,' . $this->route('id'),
            'description' => 'required|string',
            'status' => 'required|in:Pending,In Progress,Completed',
            'assigned_to' => 'required|exists:users,id',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'title.unique' => 'A task with this title already exists.',
            'description.required' => 'The description field is required.',
            'status.required' => 'The status field is required.',
            'status.in' => 'The status must be one of: Pending, In Progress, or Completed.',
            'assigned_to.required' => 'Please assign the task to a user.',
            'assigned_to.exists' => 'The selected user does not exist.',
        ];
    }
}