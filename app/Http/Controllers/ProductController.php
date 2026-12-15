<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Services\Seo\ProductPages;
use App\Services\Seo\StructuredData;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    /**
     * One commercial landing page, keyed by its URL segment.
     *
     * Each landing page is registered under its own route name with the slug
     * supplied as a route default, so the route file names the pages and this
     * action looks up the copy, its related pages and the articles linked from
     * the bottom of the page.
     */
    public function __invoke(
        ProductPages $pages,
        StructuredData $schema,
        string $product,
    ): Response {
        $page = $pages->find($product);

        abort_if($page === null, 404);

        $url = route($page['route']);

        return Inertia::render('products/show', [
            'page' => [
                ...Arr::except($page, ['related', 'articles']),
                'url' => $url,
            ],
            'navigation' => $pages->navigation(),
            'related' => $pages->related($page['related']),
            'articles' => $this->articles($page['articles']),
        ])->withViewData([
            'seo' => [
                'title' => $page['meta_title'],
                'description' => $page['meta_description'],
                'canonical' => $url,
                'type' => 'website',
            ],
            'jsonLd' => [
                $schema->service($page, $url),
                $schema->faqPage($page['faqs']),
                $schema->breadcrumbList([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => $page['label'], 'url' => $url],
                ]),
            ],
        ]);
    }

    /**
     * The published articles linked from a landing page, in the order listed.
     *
     * A slug that is not published is dropped rather than linked, so a page
     * never points a visitor or a crawler at a 404.
     *
     * @param  list<string>  $slugs
     * @return list<array{title: string, url: string, category: ?string}>
     */
    protected function articles(array $slugs): array
    {
        if ($slugs === []) {
            return [];
        }

        $posts = BlogPost::query()
            ->published()
            ->whereIn('slug', $slugs)
            ->get(['title', 'slug', 'category'])
            ->keyBy('slug');

        $articles = [];

        foreach ($slugs as $slug) {
            $post = $posts->get($slug);

            if ($post === null) {
                continue;
            }

            $articles[] = [
                'title' => $post->title,
                'url' => route('blog.show', $post->slug),
                'category' => $post->category,
            ];
        }

        return $articles;
    }
}
