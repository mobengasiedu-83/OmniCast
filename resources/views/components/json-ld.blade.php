@props(['data' => []])

{{--
    The schema.org payloads handed to the root view, one script per payload.

    The payloads are built as PHP arrays by App\Services\Seo\StructuredData and
    only encoded here. Writing the vocabulary key as a literal inside this
    template is not safe: `@` words are Blade directives, and the one that names
    the schema.org vocabulary is Inertia's, so Blade would compile the key into
    PHP and the script would stop being valid JSON. Keep every key in PHP.
--}}
@foreach (collect($data)->filter()->values() as $schema)
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
    </script>
@endforeach
