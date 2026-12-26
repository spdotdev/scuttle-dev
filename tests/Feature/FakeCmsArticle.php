<?php

namespace Spdotdev\ScuttleDev\Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class FakeCmsArticle
{
    /** @var list<object> */
    public static array $rows = [];

    public static bool $throw = false;

    /** @return Collection<int, object> */
    public static function published(string $site)
    {
        if (self::$throw) {
            throw new QueryException('testing', 'select * from cms_articles where secret = ?', ['anna@example.com'], new \PDOException('down'));
        }

        return new class
        {
            public function get()
            {
                return collect(FakeCmsArticle::$rows);
            }
        };
    }
}

class_alias(FakeCmsArticle::class, 'Spdotdev\\SdCms\\Models\\CmsArticle');
