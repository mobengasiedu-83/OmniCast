<?php

namespace App\Http\Controllers;

use App\Services\Seo\StructuredData;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * The public landing page.
     *
     * The title, description, canonical URL and SoftwareApplication payload
     * used to be typed into the root Blade view, where Blade compiled the
     * schema.org vocabulary key as one of its own directives and left the
     * script unparseable. They are built here and handed to the view instead.
     */
    public function __invoke(StructuredData $schema): Response
    {
        $description = 'OmniCast by SysUp360 is a multi-channel communication platform for SMS, voice and email broadcasting, campaign automation, contact management and delivery analytics.';
        $canonicalUrl = rtrim((string) config('app.canonical_url'), '/').'/';

        return Inertia::render('welcome')->withViewData([
            'seo' => [
                'title' => 'OmniCast | SMS, Voice & Email Broadcasting Platform',
                'description' => $description,
                'canonical' => $canonicalUrl,
                'type' => 'website',
                'og_description' => 'Create and manage SMS, voice and email broadcasting campaigns with OmniCast by SysUp360.',
            ],
            'jsonLd' => [
                $schema->softwareApplication($canonicalUrl, $description),
            ],
        ]);
    }
}
