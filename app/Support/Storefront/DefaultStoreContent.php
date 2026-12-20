<?php

namespace App\Support\Storefront;

final class DefaultStoreContent
{
    public static function about(string $storeName = 'VELORA'): string
    {
        return implode("\n\n", [
            "{$storeName} is a modern clothing label focused on clean silhouettes, durable fabrics, and pieces you can wear season after season.",
            'We design for everyday movement—work, travel, and weekends—without loud logos or throwaway trends. Each collection is edited down to essentials: tailoring that holds its shape, knitwear with honest fibers, and outerwear built for real weather.',
            'Orders ship from our studio warehouse. If you have questions about fit, care, or an existing order, our team reads every message sent through the contact form and replies by email.',
        ]);
    }

    public static function privacyPolicy(string $storeName = 'VELORA', string $contactEmail = 'hello@velora.local'): string
    {
        return implode("\n\n", [
            "This privacy policy explains how {$storeName} (\"we\", \"us\") handles personal information when you browse our website, create an account, or place an order.",
            'Information we collect may include your name, email address, shipping address, order history, and messages you send us. We use this data to fulfill orders, provide customer support, prevent fraud, and improve the storefront. Payment details entered at checkout are processed in a simulated environment for demonstration; do not use real card numbers.',
            'We store data on secure servers used to run this application. Access is limited to authorized staff who need it to operate the store. We do not sell your personal information to third parties.',
            'Session cookies keep your cart and login state while you browse. You can clear cookies in your browser settings; some features may not work without them.',
            'You may request a copy of the information we hold about you or ask us to correct it by contacting '.$contactEmail.'. We respond within a reasonable time.',
            'We may update this policy as our services change. The version published on this page is the one that applies when you use the site.',
        ]);
    }

    /**
     * @return list<string>
     */
    public static function paragraphs(?string $body): array
    {
        if ($body === null || trim($body) === '') {
            return [];
        }

        $parts = preg_split('/\R\R+/', trim($body)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn (string $part): bool => $part !== ''));
    }
}
