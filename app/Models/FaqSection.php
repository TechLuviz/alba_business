<?php

namespace App\Models;

use App\Casts\RichHtml;
use Illuminate\Database\Eloquent\Model;

/** Heading text of the FAQ section shown above the footer on every page. */
class FaqSection extends Model
{
    protected $fillable = ['eyebrow', 'heading', 'description', 'is_active'];

    protected $casts = [
        'description' => RichHtml::class,
        'is_active' => 'boolean',
    ];

    public static function current(): self
    {
        return static::latest('id')->first() ?? new static([
            'eyebrow' => 'FAQ',
            'heading' => 'Frequently Asked Questions',
            'is_active' => true,
        ]);
    }
}
