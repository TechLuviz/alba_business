<?php

namespace App\Models;

use App\Casts\RichHtml;
use Illuminate\Database\Eloquent\Model;

class ProgramSection extends Model
{
    protected $fillable = ['eyebrow', 'heading', 'heading_accent', 'description', 'is_active', 'help_image', 'help_heading', 'help_description', 'help_active'];

    protected $casts = ['is_active' => 'boolean', 'help_active' => 'boolean', 'description' => RichHtml::class, 'help_description' => RichHtml::class];

    public static function current(): self
    {
        return static::latest('id')->first() ?? new static(['is_active' => true]);
    }
}
