<?php

namespace App\Services\Seo;

use App\Models\BlogPost;

/**
 * Builds the schema.org payloads the public pages advertise.
 *
 * Every payload is assembled here as a PHP array and encoded by the `json-ld`
 * Blade component rather than typed into a template. The reason is a Blade
 * hazard: `@context` is a registered Blade directive (Inertia's), so a literal
 * `"@context": "https://schema.org"` written inside a `.blade.php` file is
 * compiled into PHP and the block stops being valid JSON. Keeping the data in
 * PHP keeps the keys out of Blade's parser, and building it from one class
 * keeps `@context`, `@type` and the property names consistent across pages.
 */
class StructuredData
{
    /**
     * The vocabulary every payload is written against.
     */
    public const CONTEXT = 'https://schema.org';

    /**
     * The company that publishes the platform.
     *
     * @return array<string, string>
     */
    public function publisher(): array
    {
        return [
            '@type' => 'Organization',
            'name' => 'SysUp360',
            'url' => 'https://sysup360.com/',
        ];
    }

    /**
     * The platform itself, advertised on the home page.
     *
     * @return array<string, mixed>
     */
    public function softwareApplication(string $url, string $description): array
    {
        return [
            '@context' => self::CONTEXT,
            '@type' => 'SoftwareApplication',
            'name' => 'OmniCast',
            'alternateName' => (string) config('app.name'),
            'url' => $url,
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'description' => $description,
            'featureList' => [
                'Bulk SMS campaigns',
                'Voice broadcast calls with IVR menus',
                'Email marketing campaigns',
                'Multi-channel voice and SMS campaigns',
                'Campaign approval workflow',
                'Prepaid GHS wallet',
                'Delivery receipts and campaign reports',
                'Automations triggered by campaign events',
                'Versioned HTTP API, signed webhooks and SMPP',
            ],
            'publisher' => $this->publisher(),
        ];
    }

    /**
     * One commercial landing page described as a service.
     *
     * @param  array<string, mixed>  $page  One entry from the product page catalogue.
     * @return array<string, mixed>
     */
    public function service(array $page, string $url): array
    {
        return [
            '@context' => self::CONTEXT,
            '@type' => 'Service',
            'name' => $page['title'],
            'serviceType' => $page['service_type'],
            'description' => $page['meta_description'],
            'url' => $url,
            'provider' => $this->publisher(),
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Ghana',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => $page['title'],
                'itemListElement' => array_map(fn (array $feature): array => [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $feature['title'],
                        'description' => $feature['copy'],
                    ],
                ], $page['features']),
            ],
        ];
    }

    /**
     * The questions a page answers, in the shape Google expects for rich results.
     *
     * @param  list<array{question: string, answer: string}>  $faqs
     * @return array<string, mixed>
     */
    public function faqPage(array $faqs): array
    {
        return [
            '@context' => self::CONTEXT,
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $faq): array => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ], $faqs),
        ];
    }

    /**
     * A trail of links from the home page down to the page being described.
     *
     * @param  list<array{name: string, url: string}>  $trail
     * @return array<string, mixed>
     */
    public function breadcrumbList(array $trail): array
    {
        return [
            '@context' => self::CONTEXT,
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (array $item, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ], $trail, array_keys($trail)),
        ];
    }

    /**
     * A published blog article.
     *
     * @return array<string, mixed>
     */
    public function blogPosting(BlogPost $post, string $url, string $description): array
    {
        return [
            '@context' => self::CONTEXT,
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $description,
            'url' => $url,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
            'articleSection' => $post->category,
            'inLanguage' => 'en',
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => ($post->updated_at ?? $post->published_at)?->toIso8601String(),
            'author' => $this->publisher(),
            'publisher' => $this->publisher(),
        ];
    }
}
