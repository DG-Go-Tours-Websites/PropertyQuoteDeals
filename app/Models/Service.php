<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $guarded = [];

    protected $casts = ['is_published' => 'boolean', 'is_featured' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function related()
    {
        return $this->belongsToMany(Service::class, 'related_services', 'service_id', 'related_id');
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class)->where('is_published', true)->orderBy('sort');
    }

    /** Split a "one per line" text column into a list. */
    public function lines(string $column): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->{$column}))));
    }

    public function url(): string
    {
        return $this->category->url('/services/'.$this->slug);
    }

    public function previewToken(): string
    {
        return substr(hash_hmac('sha256', 'preview-service-'.$this->id, config('app.key')), 0, 32);
    }
}
