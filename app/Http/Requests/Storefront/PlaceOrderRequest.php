<?php

namespace App\Http\Requests\Storefront;

use App\Enums\SimulatedPaymentMethod;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlaceOrderRequest extends FormRequest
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
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_phone' => ['required', 'string', 'max:30'],
            'shipping_address_line' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', 'max:255'],
            'saved_address_id' => ['nullable', 'integer'],
            'payment_method' => ['sometimes', Rule::enum(SimulatedPaymentMethod::class)],
            'placement_key' => ['required', 'string', 'size:64'],
        ];
    }

    /**
     * @return array{
     *     customer_name: string,
     *     customer_email: string,
     *     shipping_name: string,
     *     shipping_phone: string,
     *     shipping_address_line: string,
     *     shipping_city: string,
     *     shipping_postal_code: string,
     *     shipping_country: string,
     *     payment_method: SimulatedPaymentMethod,
     *     placement_key: string
     * }
     */
    protected function prepareForValidation(): void
    {
        if (! $this->filled('payment_method')) {
            $this->merge([
                'payment_method' => SimulatedPaymentMethod::DemoSuccess->value,
            ]);
        }

        $addressId = $this->integer('saved_address_id');
        $user = $this->user('web');

        if ($addressId < 1 || $user === null || $user->role !== UserRole::Customer) {
            return;
        }

        $address = $user->addresses()->whereKey($addressId)->first();

        if ($address === null) {
            return;
        }

        $this->merge([
            'shipping_name' => $address->recipient_name,
            'shipping_phone' => $address->phone,
            'shipping_address_line' => $address->address_line,
            'shipping_city' => $address->city,
            'shipping_postal_code' => $address->postal_code,
            'shipping_country' => $address->country,
        ]);
    }

    public function payload(): array
    {
        $validated = $this->validated();

        return [
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'shipping_name' => $validated['shipping_name'],
            'shipping_phone' => $validated['shipping_phone'],
            'shipping_address_line' => $validated['shipping_address_line'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_postal_code' => $validated['shipping_postal_code'],
            'shipping_country' => $validated['shipping_country'],
            'payment_method' => SimulatedPaymentMethod::from($validated['payment_method']),
            'placement_key' => $validated['placement_key'],
        ];
    }
}
