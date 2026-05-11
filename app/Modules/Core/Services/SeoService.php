<?php

declare(strict_types=1);

namespace App\Modules\Core\Services;

/**
 * SEO Helper — set title & description per halaman.
 *
 * Dipakai di semua controller:
 *   SeoService::set('Menu & Gizi — MBG', 'Daftar menu...');
 *
 * Di Blade layout (app-layout.blade.php):
 *   <title>{{ SeoService::title() }}</title>
 *   <meta name="description" content="{{ SeoService::description() }}">
 */
class SeoService
{
    /** @var string */
    protected static string $title = 'MBG Insights Hub';

    /** @var string */
    protected static string $description = 'Platform informasi dan manajemen operasional program Makan Bergizi Gratis — menjamin akses gizi seimbang bagi siswa Indonesia.';

    /**
     * Set SEO title & description untuk halaman saat ini.
     */
    public static function set(string $title, string $description = ''): void
    {
        static::$title = $title;

        if ($description !== '') {
            static::$description = $description;
        }
    }

    /**
     * Get current page title.
     */
    public static function title(): string
    {
        return static::$title;
    }

    /**
     * Get current page description.
     */
    public static function description(): string
    {
        return static::$description;
    }
}
