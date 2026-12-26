<?php

namespace Spdotdev\ScuttleDev\Tests\Feature;

use Illuminate\Support\Facades\Schema;
use Spdotdev\ScuttleDev\Tests\TestCase;

/** Every sd-cms article comes with a main picture (Stas, 2026-12-26): a moving one, a still one and a description. */
class ArticlePictureTest extends TestCase
{
    private const HOST = 'http://scuttle.dev';

    private const LIST = '/news';

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertTrue(class_exists(FakeCmsArticle::class));
        Schema::create('cms_articles', function ($t) {
            $t->id();
        });
    }

    protected function tearDown(): void
    {
        FakeCmsArticle::$rows = [];
        parent::tearDown();
    }

    public function test_the_article_page_shows_the_picture_and_shares_the_still_one(): void
    {
        $this->publish(['image_path' => 'cms/articles/7-moving.webp', 'image_still_path' => 'cms/articles/7-still.png', 'image_alt' => 'A plug that "clicks" into a wall']);
        $html = $this->page('/pictured');

        $this->assertStringContainsString('<source media="(prefers-reduced-motion: reduce)" srcset="/media/articles/7-still.png" />', $html);
        $this->assertStringContainsString('<img src="/media/articles/7-moving.webp" alt="A plug that &quot;clicks&quot; into a wall" width="1200" height="630"', $html);
        $this->assertStringContainsString('<meta property="og:image" content="https://scuttle.dev/media/articles/7-still.png" />', $html);
        $this->assertStringContainsString('<meta property="og:image:alt" content="A plug that &quot;clicks&quot; into a wall" />', $html);
        $this->assertStringContainsString('<meta name="twitter:image" content="https://scuttle.dev/media/articles/7-still.png" />', $html);
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $ld);
        $this->assertStringContainsString('https://scuttle.dev/media/articles/7-still.png', str_replace('\\/', '/', implode('', $ld[1])));
    }

    public function test_the_list_shows_the_still_picture(): void
    {
        $this->publish(['image_path' => 'cms/articles/7-moving.webp', 'image_still_path' => 'cms/articles/7-still.png', 'image_alt' => 'A plug']);
        $html = $this->page('');

        $this->assertStringContainsString('<img class="post-pic" src="/media/articles/7-still.png" alt="" width="1200" height="630" loading="lazy"', $html);
        $this->assertStringNotContainsString('7-moving.webp', $html);
    }

    public function test_an_article_without_a_complete_picture_keeps_the_general_card(): void
    {
        foreach ([[], ['image_path' => null, 'image_still_path' => null, 'image_alt' => null], ['image_path' => 'cms/articles/7.webp', 'image_still_path' => 'cms/articles/7.png', 'image_alt' => ' ']] as $picture) {
            $this->publish($picture);
            $html = $this->page('/pictured');
            $this->assertStringNotContainsString('/media/articles/', $html);
            $this->assertStringNotContainsString('art-pic', $html);
            $this->assertStringContainsString('og-image.png', $html);
        }
    }

    public function test_a_picture_name_and_text_cannot_carry_markup_or_leave_the_folder(): void
    {
        $this->publish(['image_path' => '../../"><script>alert(1)</script>', 'image_still_path' => '../../../.env', 'image_alt' => '"><script>alert(1)</script>']);
        foreach (['/pictured', ''] as $path) {
            $html = $this->page($path);
            $this->assertStringNotContainsString('<script>alert(1)', $html);
            $this->assertStringNotContainsString('../', (string) preg_replace('#<script.*?</script>#s', '', $html));
        }
    }

    /** @param array<string, string|null> $picture */
    private function publish(array $picture): void
    {
        FakeCmsArticle::$rows = [(object) ($picture + ['slug' => 'pictured', 'title' => 'An article with a picture', 'summary' => 'What the article says.', 'body' => 'Body text.', 'tags' => [], 'published_at' => '2026-12-26 09:00:00', 'title_nl' => null, 'summary_nl' => null, 'sells' => null])];
    }

    private function page(string $path): string
    {
        return (string) $this->get(self::HOST.self::LIST.$path)->assertOk()->getContent();
    }
}
