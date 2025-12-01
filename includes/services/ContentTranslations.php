<?php

declare(strict_types=1);

namespace App\Support;

final class ContentTranslations
{
    private static ?array $data = null;

    private static function data(): array
    {
        if (self::$data === null) {
            $path = dirname(__DIR__, 1) . '/../config/content_translations.php';
            if (is_file($path)) {
                self::$data = require $path;
            } else {
                self::$data = [];
            }
        }

        return self::$data;
    }

    public static function product(string $sku): array
    {
        $data = self::data();
        return $data['products'][$sku] ?? [];
    }

    public static function gallery(string $slug): array
    {
        $data = self::data();
        return $data['gallery'][$slug] ?? [];
    }

    public static function galleryByTitle(string $title): array
    {
        $slug = self::slugify($title);
        return $slug !== '' ? self::gallery($slug) : [];
    }

    public static function slugify(string $value): string
    {
        $slug = strtolower(trim($value));
        $slug = preg_replace('~[^\pL\d]+~u', '-', $slug);
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $slug);
        if (!is_string($slug)) {
            $slug = '';
        }
        $slug = preg_replace('~[^-\w]+~', '', $slug);
        $slug = trim($slug, '-');
        $slug = preg_replace('~-+~', '-', $slug);
        return $slug;
    }
}

