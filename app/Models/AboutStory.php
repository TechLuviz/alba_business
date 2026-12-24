<?php

namespace App\Models;

use App\Casts\RichHtml;
use Illuminate\Database\Eloquent\Model;

class AboutStory extends Model
{
    protected $fillable = [
        'eyebrow', 'heading', 'heading_accent', 'paragraph_1', 'paragraph_2',
        'quote', 'person_name', 'person_role', 'image', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'paragraph_1' => RichHtml::class, 'paragraph_2' => RichHtml::class, 'quote' => RichHtml::class];

    public static function current(): self
    {
        return static::latest('id')->first() ?? new static(['is_active' => true]);
    }
}
