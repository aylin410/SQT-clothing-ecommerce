<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'about_body' => ['required', 'string', 'max:20000'],
            'privacy_policy_body' => ['required', 'string', 'max:50000'],
        ];
    }
}
