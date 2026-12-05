<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreContactMessageRequest extends FormRequest
{
    /**
     * Phones arrive as "(62) 99999-0000", "+55 62 ..." and so on. Keep the
     * digits and drop Brazil's country code, so the rules see one format.
     */
    protected function prepareForValidation(): void
    {
        $digits = preg_replace('/\D+/', '', (string) $this->input('phone')) ?? '';
        if (strlen($digits) > 11 && str_starts_with($digits, '55')) {
            $digits = substr($digits, 2);
        }

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => trim((string) $this->input('email')),
            'phone' => $digits,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $attachment = config('contact.attachment');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            // Area code (2 digits) + 8 digits landline or 9 digits mobile.
            'phone' => ['required', 'regex:/^[1-9]{2}9?\d{8}$/'],
            'message' => ['required', 'string', 'max:5000'],
            'attachment' => [
                'required',
                File::types($attachment['mimes'])->max($attachment['max_kilobytes']),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'message' => 'mensagem',
            'attachment' => 'arquivo',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'email' => 'Informe um e-mail válido.',
            'max' => 'O campo :attribute é longo demais.',
            'phone.regex' => 'Informe o telefone com DDD, por exemplo (62) 99999-0000.',
            'attachment.mimes' => 'O arquivo deve ser PDF, DOC, DOCX, TXT ou ODT.',
            'attachment.max' => 'O arquivo deve ter no máximo 500 KB.',
        ];
    }
}
