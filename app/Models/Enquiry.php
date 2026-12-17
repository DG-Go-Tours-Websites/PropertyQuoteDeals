<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'inspection_scheduled' => 'Inspection Scheduled',
        'quoted' => 'Quoted',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'lost' => 'Lost',
    ];

    protected $guarded = [];

    protected $casts = [
        'answers' => 'array', 'first_touch' => 'array', 'last_touch' => 'array',
        'consent' => 'boolean', 'marketing_consent' => 'boolean',
        'consented_at' => 'datetime', 'crm_synced_at' => 'datetime',
    ];

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /** Visitor text made safe for Markdown emails, so it cannot become a link or image. */
    public static function plain(?string $value): string
    {
        return str_replace(['[', ']'], ['\\[', '\\]'], (string) $value);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function files()
    {
        return $this->hasMany(EnquiryFile::class);
    }

    public function notes()
    {
        return $this->hasMany(EnquiryNote::class)->latest();
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class)->withPivot('sent_at', 'sent_by');
    }
}
