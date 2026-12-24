<?php

namespace Tests\Unit;

use App\Support\RichText;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RichTextTest extends TestCase
{
    public function test_old_plain_text_displays_as_written(): void
    {
        $this->assertSame("<p>Tom &amp; Jerry 5 &lt; 6<br>\nnext</p>", RichText::html("Tom & Jerry 5 < 6\nnext"));
    }

    public function test_saved_value_is_stable_when_saved_and_shown_again(): void
    {
        $once = RichText::normalize('Tom & Jerry');
        $this->assertSame('<p>Tom &amp; Jerry</p>', $once);
        $this->assertSame($once, RichText::normalize($once));
        $this->assertSame($once, RichText::html($once));
    }

    #[DataProvider('unsafe')]
    public function test_unsafe_markup_is_removed(string $in): void
    {
        foreach ([RichText::normalize($in), RichText::html($in), RichText::words($in)] as $out) {
            $this->assertDoesNotMatchRegularExpression('/<script|<img|<[^>]*\son\w+=|href="javascript/i', (string) $out);
        }
    }

    public static function unsafe(): array
    {
        return [
            ['<p>a</p><script>alert(1)</script>'],
            ['<script>alert(1)</script>'],
            ['<p onclick="x()">a</p>'],
            ['<p><a href="javascript:alert(1)">a</a></p>'],
            ['<img src=x onerror=alert(1)>'],
        ];
    }

    #[DataProvider('blank')]
    public function test_empty_editor_is_null(?string $in): void
    {
        $this->assertNull(RichText::normalize($in));
        $this->assertSame('', RichText::html($in));
    }

    public static function blank(): array
    {
        return [[null], [''], ['<p><br></p>'], ['<p>&nbsp;</p>'], ['<ul><li><br></li></ul>']];
    }

    public function test_text_is_plain_and_decoded(): void
    {
        $this->assertSame('One & two three', RichText::text('<p>One &amp; <strong>two</strong></p><p>three</p>'));
        $this->assertSame('5 < 6 and more', RichText::text('5 < 6 and more'));
    }

    public function test_words_wraps_text_but_not_tags(): void
    {
        $this->assertSame(
            '<p><span class="pd-word" style="--w: 0">A</span> <strong><span class="pd-word" style="--w: 1">b</span></strong></p>',
            RichText::words('<p>A <strong>b</strong></p>')
        );
    }
}
