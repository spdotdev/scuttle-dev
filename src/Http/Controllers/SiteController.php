<?php

namespace Spdotdev\ScuttleDev\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Spdotdev\ScuttleDev\Archive;
use Spdotdev\ScuttleDev\Cases;
use Spdotdev\ScuttleDev\Catalog;
use Spdotdev\ScuttleDev\Dutch;
use Spdotdev\ScuttleDev\Landing;
use Spdotdev\ScuttleDev\Posts;
use Spdotdev\ScuttleDev\Projects;

class SiteController
{
    public function index(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::site');
    }

    public function privacy(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::privacy');
    }

    public function pricing(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::pricing');
    }

    public function healthCheck(): View
    {
        return $this->productView('health-plan');
    }

    public function healthCheckSample(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::health-check-sample');
    }

    public function phpCheck(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::php-check');
    }

    public function nis2(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::nis2');
    }

    public function landing(Request $request): View
    {
        $slug = basename($request->path());

        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::landing', ['slug' => $slug, 'p' => Landing::all()[$slug], 'nl' => Landing::dutch($slug)]);
    }

    public function product(string $slug): View
    {
        // The Health Plan keeps its own address.
        abort_if($slug === 'health-plan', 404);

        return $this->productView($slug);
    }

    public function caseStudy(string $slug): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::case-study', ['c' => Cases::get($slug)]);
    }

    public function work(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::work');
    }

    public function cases(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::cases');
    }

    public function news(Request $request): View
    {
        // The archive has an end: a month outside it, or a period without an article, does not exist (a crawler
        // once walked the calendar through every month from 2010 to 2036). A filtered list is not for the index.
        $month = $request->query('m');
        $period = $request->query('p');
        $posts = Posts::all();
        abort_if($month !== null && ! (is_string($month) && Archive::hasMonth(Archive::tree($posts), $month)), 404);
        abort_if($period !== null && ! (is_string($period) && Archive::hasPeriod($posts, $period)), 404);

        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::news', ['filtered' => $month !== null || $period !== null]);
    }

    public function newsNl(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::news-nl', ['posts' => Posts::all()]);
    }

    public function newsPost(string $slug): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::news-post', ['post' => Posts::get($slug)]);
    }

    public function company(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::company');
    }

    public function projects(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::projects');
    }

    public function project(string $slug): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::project', ['pr' => Projects::get($slug)]);
    }

    public function projectDocs(string $slug): View
    {
        $pr = Projects::get($slug);
        abort_unless(count($pr['docs']) > 0, 404);

        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::project-docs', ['pr' => $pr]);
    }

    public function contact(): View
    {
        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::contact');
    }

    public function robots(): Response
    {
        return $this->staticFile('robots.txt', 'text/plain; charset=utf-8')->header('Cache-Control', 'public, max-age=3600');
    }

    /** Atom feed of the news articles: titles and summaries as plain text, dates from the article, malformed ones skipped. */
    public function feed(): Response
    {
        $clean = fn (string $t): string => trim((string) preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', html_entity_decode(strip_tags($t), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $entries = [];
        foreach (Posts::all() as $post) {
            if (! preg_match('/^[a-z0-9-]+$/', $post['slug']) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $post['date'])) {
                continue;
            }
            $entries[] = [
                'title' => $clean($post['title']) ?: $post['slug'],
                'url' => 'https://scuttle.dev/news/'.$post['slug'],
                'updated' => date('c', (int) strtotime($post['date'].' 12:00:00 UTC')),
                'summary' => $clean($post['summary']),
                'ts' => (int) strtotime($post['date'].' 12:00:00 UTC'),
            ];
        }
        usort($entries, fn ($a, $b) => $b['ts'] <=> $a['ts']);
        $updated = date('c', $entries[0]['ts'] ?? 0);

        return response()->view('scuttle::feed', ['entries' => $entries, 'updated' => $updated], 200, ['Content-Type' => 'application/atom+xml; charset=utf-8', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function sitemap(): Response
    {
        // The static file plus every article that only exists in sd-cms.
        $xml = (string) file_get_contents(__DIR__.'/../../../public/sitemap.xml');
        $extra = '';
        foreach (Posts::all() as $post) {
            // Only well-formed slugs and dates reach the XML; the rest is skipped.
            if (! preg_match('/^[a-z0-9-]+$/', $post['slug']) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $post['date'])) {
                continue;
            }
            $loc = 'https://scuttle.dev/news/'.$post['slug'];
            if (! str_contains($xml, '<loc>'.$loc.'</loc>')) {
                $extra .= "    <url>\n        <loc>".$loc."</loc>\n        <lastmod>".$post['date']."</lastmod>\n        <changefreq>yearly</changefreq>\n        <priority>0.6</priority>\n    </url>\n";
            }
        }
        $xml = str_replace('</urlset>', $extra.'</urlset>', $xml);

        // The news index changes when an article is added: its lastmod is the date of the newest article.
        $dates = array_values(array_filter(array_column(Posts::all(), 'date'), fn ($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $d) === 1));
        if ($dates !== []) {
            $xml = (string) preg_replace('#(<loc>https://scuttle\.dev/news</loc>\s*<lastmod>)[^<]*#', '${1}'.max($dates), $xml, 1);
        }

        // Pages that exist in both languages: every address lists both twins, and the Dutch one is a url of its own.
        $xml = str_replace('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', '<urlset xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', $xml);
        $xml = (string) preg_replace_callback('#<url>\s*<loc>(https://scuttle\.dev(/[^<]*))</loc>(.*?)</url>#s', function (array $m): string {
            $path = $m[2];
            if (! Dutch::paired($path)) {
                return $m[0];
            }
            $en = Dutch::enUrl($path);
            $nl = Dutch::nlUrl($path);
            $alt = "\n    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"$en\"/>\n    <xhtml:link rel=\"alternate\" hreflang=\"nl\" href=\"$nl\"/>\n    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"$en\"/>";

            return "<url>\n    <loc>$en</loc>".$m[3].$alt."\n  </url>\n  <url>\n    <loc>$nl</loc>".$m[3].$alt."\n  </url>";
        }, $xml);

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function legal(string $name): Response
    {
        return $this->staticFile('legal/'.$name.'.pdf', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="'.$name.'.pdf"');
    }

    public function vcard(): Response
    {
        return $this->staticFile('scuttledev.vcf', 'text/vcard; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="scuttle-development.vcf"')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    public function signatureLogo(): Response
    {
        return $this->staticFile('mail/signature-logo.png', 'image/png')
            ->header('Cache-Control', 'public, max-age=604800');
    }

    private function productView(string $slug): View
    {
        $p = Catalog::get($slug);
        $related = array_values(array_filter(Catalog::all(), fn (array $o) => $o['group'] === $p['group'] && $o['slug'] !== $slug));

        // @phpstan-ignore argument.type (the scuttle:: namespace is registered at runtime via loadViewsFrom, so it is not resolvable during package-only static analysis)
        return view('scuttle::product', ['p' => $p, 'related' => $related]);
    }

    /**
     * Serve a shipped static file from the package's public/ directory at the
     * site root (the published vendor path is not at the web root, so crawler
     * files must be routed explicitly).
     */
    private function staticFile(string $name, string $contentType): Response
    {
        $path = __DIR__.'/../../../public/'.$name;
        abort_unless(is_file($path), 404);

        return response((string) file_get_contents($path), 200, ['Content-Type' => $contentType]);
    }
}
