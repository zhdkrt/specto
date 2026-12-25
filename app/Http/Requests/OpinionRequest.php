<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpinionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'score' => ['nullable', 'integer', 'between:1,10'],
            'body' => ['nullable', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if (! $this->filled('score') && ! $this->filled('body')) {
                $validator->errors()->add('body', 'Поставьте оценку или напишите отзыв.');
            }
        });
    }
}
