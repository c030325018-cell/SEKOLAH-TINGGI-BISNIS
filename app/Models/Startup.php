<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Startup extends Model
{
    use HasFactory, HasUniqueSlug;

    public const STAGES = [
        'ideation' => 'Ideation',
        'mvp' => 'MVP',
        'growth' => 'Growth',
        'graduated' => 'Graduated',
    ];

    protected $fillable = [
        'name',
        'slug',
        'product_name',
        'tagline',
        'category',
        'stage',
        'founder_names',
        'cohort_year',
        'description',
        'image_path',
        'website_url',
        'contact_email',
        'is_featured',
        'is_published',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function stageLabel(): string
    {
        return self::STAGES[$this->stage] ?? ucfirst($this->stage);
    }
}
