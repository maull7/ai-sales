<?php

namespace App\Models;

use Database\Factories\FunnelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'name',
    'product_name',
    'features',
    'target_audience',
    'price',
    'unique_selling_points',
    'slug',
    'status',
    'headline',
    'subheadline',
    'description',
    'style_template',
    'cta_label',
])]
class Funnel extends Model
{
    /** @use HasFactory<FunnelFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'features'              => 'array',
            'unique_selling_points' => 'array',
            'published_at'          => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(FunnelPage::class)->orderBy('position');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class)->latest();
    }
}
