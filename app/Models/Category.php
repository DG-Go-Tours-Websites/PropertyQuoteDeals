<?php

namespace App\Models;

use App\Support\Site;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    protected $casts = ['content' => 'array', 'form' => 'array', 'is_published' => 'boolean'];

    public function services()
    {
        return $this->hasMany(Service::class)->orderBy('sort');
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class)->whereNull('service_id')->where('is_published', true)->orderBy('sort');
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort');
    }

    /** Absolute URL on this category's own subdomain. */
    public function url(string $path = '/'): string
    {
        return Site::url($this->subdomain, $path);
    }
}
