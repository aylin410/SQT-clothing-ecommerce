<x-layouts.storefront title="About us">
    <article class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">About {{ $settings->store_name }}</h1>
        <x-storefront.content-paragraphs :paragraphs="$settings->aboutParagraphs()" class="mt-6" />
    </article>
</x-layouts.storefront>
