<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreSettingsRequest extends FormRequest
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
            'store_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'store_address' => ['nullable', 'string', 'max:255'],
            'shipping_flat_fee' => ['required', 'numeric', 'min:0', 'max:9999'],
            'free_shipping_threshold' => ['nullable', 'numeric', 'min:0', 'max:999999'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        $validated = $this->validated();
        $threshold = $validated['free_shipping_threshold'] ?? null;

        return [
            ...$validated,
            'free_shipping_threshold' => $threshold === null || $threshold === '' ? null : $threshold,
        ];
    }
}
