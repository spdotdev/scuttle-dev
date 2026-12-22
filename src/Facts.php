<?php

namespace Spdotdev\ScuttleDev;

/**
 * Facts that change with the outside world, in one place so a bump is one edit.
 *
 * The weekly workflow (scripts/check-php-facts.py, job "facts" in live-links.yml) reads php.net and fails when
 * PHP_LATEST is behind, naming the string to change. Version numbers in news articles (Posts.php) are a dated record
 * of one release and are not meant to move.
 */
final class Facts
{
    /** Latest security release per PHP series, as php.net lists it. The home page names the 8.4 one. */
    public const PHP_LATEST = ['8.5' => '8.5.14', '8.4' => '8.4.29', '8.3' => '8.3.38'];

    /** The 8.4 release before PHP_LATEST['8.4'], shown as "from → to" in the hero command line. */
    public const PHP_HERO_PREVIOUS = '8.4.28';

    /** Release date of PHP_LATEST['8.4'], English and Dutch (the Dutch pages are rendered from the same constant). */
    public const PHP_HERO_DATE = '17 Dec 2026';

    public const PHP_HERO_DATE_NL = '17 dec 2026';

    /**
     * What PHP_LATEST['8.4'] fixed, in the hero command line. Count it from the release notes (NEWS in php-src, the
     * entries that say "remote code execution") and reword it when a release has none. 8.4.29 has none: its NEWS
     * lists 15 "Fixed GHSA" entries (SQL injection and command injection through escaping bypasses among them).
     */
    public const PHP_HERO_FIX = '15 security bugs fixed';

    public const PHP_HERO_FIX_NL = '15 beveiligingslekken verholpen';
}
