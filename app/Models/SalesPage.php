<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesPage extends Model
{
    protected $fillable = ['user_id', 'product_name', 'style_template', 'input_data', 'content_json'];

    protected $casts = [
        'input_data'   => 'array',
        'content_json' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
