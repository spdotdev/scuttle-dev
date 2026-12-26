<?php

namespace Spdotdev\ScuttleDev\Tests\Feature;

use Spdotdev\ScuttleDev\Facts;
use Spdotdev\ScuttleDev\Tests\TestCase;

/** The PHP release facts live in src/Facts.php only; the pages and the weekly php.net check read them from there. */
class FactsTest extends TestCase
{
    public function test_the_hero_command_line_uses_the_constants_in_both_languages(): void
    {
        $latest = Facts::PHP_LATEST['8.4'];
        $this->assertSame(1, preg_match('/^8\.4\.\d+$/', $latest));
        $this->assertSame(1, preg_match('/^8\.4\.\d+$/', Facts::PHP_HERO_PREVIOUS));
        $this->assertLessThan(0, version_compare(Facts::PHP_HERO_PREVIOUS, $latest), 'the previous release is older than the latest');

        $en = (string) $this->get('http://scuttle.dev/')->assertOk()->getContent();
        $this->assertStringContainsString('PHP '.$latest.'</span>', $en);
        $this->assertStringContainsString('security release '.Facts::PHP_HERO_DATE.'</span><span>'.Facts::PHP_HERO_PREVIOUS.' → '.$latest.'</span><span>'.Facts::PHP_HERO_FIX.'</span>', $en);

        $nl = (string) $this->get('http://scuttle.dev/nl')->assertOk()->getContent();
        $this->assertStringContainsString('PHP '.$latest.'</span>', $nl);
        $this->assertStringContainsString('beveiligingsrelease '.Facts::PHP_HERO_DATE_NL.'</span><span>'.Facts::PHP_HERO_PREVIOUS.' → '.$latest.'</span><span>'.Facts::PHP_HERO_FIX_NL.'</span>', $nl);
    }

    public function test_no_view_hard_codes_a_php_patch_version(): void
    {
        foreach (glob(__DIR__.'/../../resources/views/{,partials/}*.blade.php', GLOB_BRACE) as $file) {
            $this->assertSame(0, preg_match('/\b8\.[2-5]\.\d{1,2}\b/', (string) file_get_contents($file)), basename($file).' names a PHP patch version: use Spdotdev\ScuttleDev\Facts');
        }
    }

    public function test_the_weekly_check_reads_the_same_constants(): void
    {
        $script = (string) file_get_contents(__DIR__.'/../../scripts/check-php-facts.py');
        $this->assertStringContainsString('src/Facts.php', $script);
        $workflow = (string) file_get_contents(__DIR__.'/../../.github/workflows/live-links.yml');
        $this->assertStringContainsString('scripts/check-php-facts.py', $workflow);
    }

    public function test_an_ended_php_series_leaves_the_version_check_by_itself(): void
    {
        $this->travelTo('2026-12-31 12:00:00');
        $this->assertStringContainsString('<td>8.2</td>', (string) $this->get('http://scuttle.dev/php-check')->getContent());

        $this->travelTo('2027-01-01 00:30:00');
        $en = (string) $this->get('http://scuttle.dev/php-check')->assertOk()->getContent();
        $this->assertStringNotContainsString('<td>8.2</td>', $en);
        $this->assertStringContainsString('Older than 8.3: no security fixes any more.', $en);
        $this->assertStringContainsString('8.4, 8.5 or 8.6: supported.', $en);
        $nl = (string) $this->get('http://scuttle.dev/nl/php-check')->assertOk()->getContent();
        $this->assertStringContainsString('8.3: beveiligingsupdates tot en met 31 december 2027.', $nl);
        $this->assertStringContainsString('8.4, 8.5 of 8.6: ondersteund.', $nl);
    }
}
