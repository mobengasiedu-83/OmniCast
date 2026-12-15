<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\LegalDocument;
use App\Models\SupportArticle;
use App\Services\Legal\LegalLibrary;
use App\Services\Seo\ProductPages;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * List crawlable public pages and published content.
     */
    public function __invoke(LegalLibrary $legal, ProductPages $products): Response
    {
        $productUrls = collect($products->all())
            ->map(fn (array $page): string => route($page['route']))
            ->all();

        $urls = collect([
            route('home'),
            ...$productUrls,
            route('pricing'),
            route('contact.show'),
            route('api-docs'),
            route('blog.index'),
            route('help.index'),
            route('legal.index'),
        ])->map(fn (string $url): array => ['loc' => $url])
            ->all();

        $urls = [
            ...$urls,
            ...BlogPost::query()
                ->published()
                ->get(['slug', 'published_at', 'updated_at'])
                ->map(fn (BlogPost $post): array => [
                    'loc' => route('blog.show', $post->slug),
                    'lastmod' => ($post->updated_at ?? $post->published_at)?->toAtomString(),
                ])
                ->all(),
            ...SupportArticle::query()
                ->published()
                ->orderBy('id')
                ->get(['slug', 'published_at', 'updated_at'])
                ->map(fn (SupportArticle $article): array => [
                    'loc' => route('help.show', $article->slug),
                    'lastmod' => ($article->updated_at ?? $article->published_at)?->toAtomString(),
                ])
                ->all(),
            ...$legal->documents()
                ->map(fn (LegalDocument $document): array => [
                    'loc' => $document->url(),
                    'lastmod' => ($document->publishedVersion?->updated_at
                        ?? $document->publishedVersion?->published_at)?->toAtomString(),
                ])
                ->all(),
        ];

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
