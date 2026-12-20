<?php

namespace App\Models;

use App\Services\Checkout\ShippingCalculator;
use App\Support\Storefront\DefaultStoreContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'store_name',
    'contact_email',
    'contact_phone',
    'store_address',
    'shipping_flat_fee',
    'free_shipping_threshold',
    'about_body',
    'privacy_policy_body',
])]
class StoreSetting extends Model
{
    protected function casts(): array
    {
        return [
            'shipping_flat_fee' => 'decimal:2',
            'free_shipping_threshold' => 'decimal:2',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::defaults();
    }

    public static function defaults(): self
    {
        return new static([
            'store_name' => 'VELORA',
            'contact_email' => 'hello@velora.local',
            'contact_phone' => '',
            'store_address' => '',
            'shipping_flat_fee' => ShippingCalculator::FLAT_RATE,
            'free_shipping_threshold' => null,
            'about_body' => DefaultStoreContent::about('VELORA'),
            'privacy_policy_body' => DefaultStoreContent::privacyPolicy('VELORA', 'hello@velora.local'),
        ]);
    }

    public function resolvedAboutBody(): string
    {
        $body = $this->about_body;

        if ($body !== null && trim($body) !== '') {
            return trim($body);
        }

        return DefaultStoreContent::about((string) $this->store_name);
    }

    public function resolvedPrivacyPolicyBody(): string
    {
        $body = $this->privacy_policy_body;

        if ($body !== null && trim($body) !== '') {
            return trim($body);
        }

        return DefaultStoreContent::privacyPolicy(
            (string) $this->store_name,
            (string) ($this->contact_email ?: 'hello@velora.local'),
        );
    }

    /**
     * @return list<string>
     */
    public function aboutParagraphs(): array
    {
        return DefaultStoreContent::paragraphs($this->resolvedAboutBody());
    }

    /**
     * @return list<string>
     */
    public function privacyPolicyParagraphs(): array
    {
        return DefaultStoreContent::paragraphs($this->resolvedPrivacyPolicyBody());
    }
}
