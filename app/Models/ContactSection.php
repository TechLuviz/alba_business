<?php

namespace App\Models;

use App\Casts\RichHtml;
use Illuminate\Database\Eloquent\Model;

class ContactSection extends Model
{
    protected $fillable = ['heading', 'heading_accent', 'description', 'email', 'phone', 'address', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'description' => RichHtml::class];

    public static function current(): self
    {
        return static::latest('id')->first() ?? new static(['is_active' => true]);
    }
}
