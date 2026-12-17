<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ContactStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:160'],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
            'website' => ['nullable', 'string', 'max:0'],
            'form_started_at' => ['nullable', 'integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website.max' => 'Spam detection triggered. Please try again.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $startedAt = $this->integer('form_started_at');
                if ($startedAt > 0 && (time() - $startedAt) < 2) {
                    $validator->errors()->add('message', 'Please take a moment before submitting the form.');
                }
            },
        ];
    }
}
