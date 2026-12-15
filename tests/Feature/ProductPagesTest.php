<?php

use App\Http\Controllers\ProductController;
use App\Models\BlogPost;
use App\Services\Seo\ProductPages;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->withoutVite();
});

/**
 * Decode every schema.org payload the root view printed into a response.
 *
 * A payload whose `@context` key was mangled is not valid JSON, so decoding
 * with JSON_THROW_ON_ERROR and checking the key both fail the test.
 *
 * @return list<array<string, mixed>>
 */
function decodedJsonLd(string $html): array
{
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);

    return array_map(function (string $json): array {
        $payload = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

        expect($payload['@context'] ?? null)->toBe('https://schema.org');

        return $payload;
    }, $matches[1]);
}

/**
 * The `@type` of every payload in the given list.
 *
 * @param  list<array<string, mixed>>  $payloads
 * @return list<string>
 */
function jsonLdTypes(array $payloads): array
{
    return array_column($payloads, '@type');
}

it('serves a commercial landing page for every product', function (string $slug, string $route): void {
    $page = app(ProductPages::class)->find($slug);

    $response = $this->get(route($route));

    $response->assertOk()
        ->assertSee('<title>'.e($page['meta_title']).'</title>', false)
        ->assertSee('rel="canonical" href="'.route($route).'"', false)
        ->assertSee('name="description" content="'.e($page['meta_description']).'"', false)
        ->assertInertia(fn (Assert $inertia) => $inertia
            ->component('products/show')
            ->where('page.slug', $slug)
            ->where('page.route', $route)
            ->where('page.url', route($route))
            ->where('page.title', $page['title'])
            ->where('page.meta_title', $page['meta_title'])
            ->where('page.meta_description', $page['meta_description'])
            ->has('page.features', count($page['features']))
            ->has('page.steps', count($page['steps']))
            ->has('page.faqs', count($page['faqs']))
            ->has('navigation', count(app(ProductPages::class)->all()))
            ->has('related', count($page['related']))
        );

    $payloads = decodedJsonLd($response->getContent());

    expect(jsonLdTypes($payloads))->toBe(['Service', 'FAQPage', 'BreadcrumbList']);

    $service = collect($payloads)->firstWhere('@type', 'Service');

    expect($service['url'])->toBe(route($route))
        ->and($service['serviceType'])->toBe($page['service_type'])
        ->and($service['hasOfferCatalog']['itemListElement'])->toHaveCount(count($page['features']));
})->with(fn (): array => array_values(array_map(
    fn (array $page): array => [$page['slug'], $page['route']],
    app(ProductPages::class)->all(),
)));

it('links only to the published articles it lists', function (): void {
    $page = collect(app(ProductPages::class)->all())
        ->first(fn (array $page): bool => $page['articles'] !== []);
    $listed = $page['articles'];

    BlogPost::query()->create([
        'title' => 'A published guide', 'slug' => $listed[0], 'body' => 'Guide body.',
        'status' => 'published', 'published_at' => now(),
    ]);
    BlogPost::query()->create([
        'title' => 'A draft guide', 'slug' => $listed[1] ?? 'unlisted-draft', 'body' => 'Draft body.',
        'status' => 'draft',
    ]);

    $this->get(route($page['route']))
        ->assertOk()
        ->assertInertia(fn (Assert $inertia) => $inertia
            ->has('articles', 1)
            ->where('articles.0.title', 'A published guide')
            ->where('articles.0.url', route('blog.show', $listed[0]))
        );
});

it('returns not found for a landing page slug outside the catalogue', function (): void {
    Route::middleware('web')->get('/products-under-test/{product}', ProductController::class);

    $this->get('/products-under-test/not-a-product')->assertNotFound();
    $this->get('/products-under-test/features')->assertOk();
});

it('advertises every landing page in the sitemap', function (): void {
    $response = $this->get(route('sitemap'));

    $response->assertOk();

    $sitemap = simplexml_load_string($response->getContent(), SimpleXMLElement::class, LIBXML_NONET);
    $sitemap->registerXPathNamespace('sm', 'http://www.sitemaps.org/schemas/sitemap/0.9');

    $locations = collect($sitemap->xpath('//sm:url/sm:loc'))
        ->map(fn (SimpleXMLElement $location): string => (string) $location);

    expect($locations)->toContain(...array_map(
        fn (array $page): string => route($page['route']),
        array_values(app(ProductPages::class)->all()),
    ));
});

it('describes a published article with a BlogPosting payload', function (): void {
    $post = BlogPost::query()->create([
        'title' => 'Public guide', 'slug' => 'public-guide', 'body' => '# A public guide body.',
        'meta_title' => 'Helpful guide SEO title', 'meta_description' => 'A practical guide.',
        'status' => 'published', 'published_at' => now(),
    ]);

    $response = $this->get(route('blog.show', $post->slug));

    $response->assertOk()
        ->assertSee('<title>Helpful guide SEO title</title>', false)
        ->assertSee('rel="canonical" href="'.route('blog.show', $post->slug).'"', false)
        ->assertSee('name="description" content="A practical guide."', false);

    $payloads = decodedJsonLd($response->getContent());

    expect(jsonLdTypes($payloads))->toBe(['BlogPosting']);

    $posting = $payloads[0];

    expect($posting['headline'])->toBe('Public guide')
        ->and($posting['url'])->toBe(route('blog.show', $post->slug));
});
