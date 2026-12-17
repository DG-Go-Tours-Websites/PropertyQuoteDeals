<?php

namespace App\Support;

use App\Models\Category;

/** Which of the three hosts is being served, and how to link between them. */
class Site
{
    private ?Category $category = null;

    public function setCategory(?Category $category): void
    {
        $this->category = $category;
    }

    /** The current service category, or null on the main site. */
    public function category(): ?Category
    {
        return $this->category;
    }

    public static function url(?string $subdomain, string $path = '/'): string
    {
        $host = ($subdomain ? $subdomain.'.' : '').config('site.domain');
        $port = config('site.port') ? ':'.config('site.port') : '';

        return config('site.scheme').'://'.$host.$port.'/'.ltrim($path, '/');
    }

    public static function main(string $path = '/'): string
    {
        return self::url(config('site.main_subdomain'), $path);
    }
}
