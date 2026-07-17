<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => $this->input('phone', $this->input('tel')),
            'comment' => $this->input('comment', $this->input('message')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'phone:RU'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'comment' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажите имя.',
            'name.min' => 'Имя должно содержать минимум :min символа.',
            'name.max' => 'Имя не должно быть длиннее :max символов.',
            'phone.required' => 'Укажите телефон.',
            'phone' => 'Проверьте правильность номера телефона',
            'email.required' => 'Укажите email.',
            'email.email' => 'Укажите корректный email.',
            'email.max' => 'Email не должен быть длиннее :max символов.',
            'comment.required' => 'Опишите задачу.',
            'comment.min' => 'Комментарий должен содержать минимум :min символов.',
            'comment.max' => 'Комментарий не должен быть длиннее :max символов.',
        ];
    }
}
