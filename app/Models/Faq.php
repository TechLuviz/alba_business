<?php

namespace App\Models;

use App\Casts\RichHtml;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['question', 'answer', 'sort_order', 'is_active'];

    protected $casts = [
        'answer' => RichHtml::class,
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
