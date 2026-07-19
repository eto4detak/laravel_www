<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|min:2|max:100',
            'email' => ['required', 'min:2', 'max:100', 'email'],
            'subject' => 'required',
            'message' => 'required',
        ];
    }

    public function messages() : array
    {
       return [
            'name.required' => 'Введите имя',
            'email.required' => 'Введите email',
            'subject.required' => 'Введите тему',
            'message.required' => 'Введите сообщение',
            'name.min' => 'Имя должно содержать минимум 2 символа',
       ];
    }
}
