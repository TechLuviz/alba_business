<?php

namespace App\Support;

use Closure;

/** Description fields written in the Summernote editor: validation, cleaning before saving, and safe output. */
class RichText
{
    private const TAGS = '#<(p|br|strong|b|em|i|u|ul|ol|li|h[1-6]|blockquote|a|hr|div|span)(\s[^>]*)?/?>#i';
    private const BLOCKS = '#^<(p|ul|ol|h[2-4]|blockquote|hr)\b#i';

    /** No length or character limits; a required field needs visible text (an empty editor sends "<p><br></p>"). */
    public static function rule(bool $required): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            function (string $attribute, mixed $value, Closure $fail) use ($required) {
                if ($required && self::text($value) === '') {
                    $fail('The :attribute field is required.');
                }
            },
        ];
    }

    /** Clean HTML ready to store, or null when there is no visible text. */
    public static function normalize(?string $value): ?string
    {
        return self::html($value) ?: null;
    }

    /** Safe HTML for the page. Text saved before the editor existed is escaped and keeps its line breaks. */
    public static function html(?string $value): string
    {
        $value = trim((string) $value);
        if (self::text($value) === '') {
            return '';
        }
        if (! preg_match(self::TAGS, $value)) {
            return '<p>' . nl2br(htmlspecialchars($value, ENT_NOQUOTES, 'UTF-8'), false) . '</p>';
        }

        $html = HtmlSanitizer::clean($value);

        return preg_match(self::BLOCKS, $html) ? $html : "<p>{$html}</p>";
    }

    /** Same as html(), with every word in its own span so it can be animated in turn. */
    public static function words(?string $value): string
    {
        $n = 0;
        $parts = preg_split('/(<[^>]+>)/', self::html($value), -1, PREG_SPLIT_DELIM_CAPTURE);
        foreach ($parts as $i => $part) {
            if ($i % 2 === 0) {
                // the delay stops growing after 40 words so long text does not take ages to appear
                $parts[$i] = preg_replace_callback('/\S+/u', function ($m) use (&$n) {
                    return '<span class="pd-word" style="--w: ' . min($n++, 40) . '">' . $m[0] . '</span>';
                }, $part);
            }
        }

        return implode('', $parts);
    }

    /** Plain text for meta tags, previews and cards. */
    public static function text(?string $value): string
    {
        $value = (string) $value;

        return preg_match(self::TAGS, $value) ? HtmlSanitizer::text($value) : trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $value));
    }
}
