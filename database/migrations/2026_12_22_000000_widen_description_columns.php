<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Descriptions are written in the Summernote editor without a length limit. */
return new class extends Migration
{
    /** table => [column => nullable] */
    private const COLUMNS = [
        'about_banners' => ['description' => true],
        'about_ctas' => ['description' => true],
        'about_principles' => ['description' => false],
        'about_sections' => ['description' => true],
        'about_stories' => ['paragraph_1' => true, 'paragraph_2' => true, 'quote' => true],
        'audience_cards' => ['description' => true],
        'audience_sections' => ['description' => true],
        'contact_banners' => ['description' => true],
        'contact_sections' => ['description' => true],
        'hero_slides' => ['description' => true],
        'hero_videos' => ['description' => true],
        'insight_articles' => ['description' => false, 'seo_description' => true],
        'insight_article_contents' => ['body' => false],
        'insight_cards' => ['description' => false],
        'insight_cta_cards' => ['description' => true],
        'insight_page_banners' => ['description' => true],
        'insight_sections' => ['description' => true],
        'problem_sections' => ['description' => true],
        'program_cards' => ['banner_description' => true, 'about_text' => true, 'seo_description' => true],
        'program_page_banners' => ['description' => true],
        'program_points' => ['description' => true],
        'program_sections' => ['description' => true, 'help_description' => true],
        'reel_sections' => ['description' => true],
        'seo_settings' => ['meta_description' => true],
        'team_sections' => ['description' => true],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, function (Blueprint $t) use ($columns) {
                foreach ($columns as $column => $nullable) {
                    $t->longText($column)->nullable($nullable)->change();
                }
            });
        }
    }

    public function down(): void
    {
        // Left wide on purpose: narrowing the columns would cut off saved text.
    }
};
