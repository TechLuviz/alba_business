<?php

namespace Tests\Feature;

use App\Models\InsightArticle;
use App\Models\InsightCtaCard;
use App\Models\ProgramSection;
use App\Models\SeoSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RichDescriptionsTest extends TestCase
{
    use DatabaseTransactions;

    private const RICH = '<p>We trained 250+ founders (2026) &amp; <strong>counting</strong>! 😀</p><ul><li>One</li></ul>';

    protected function setUp(): void
    {
        parent::setUp();
        // The migrations cannot build an empty database, so this needs a copy of the site database:
        // DB_CONNECTION=mysql DB_DATABASE=<copy> php artisan test
        if (! Schema::hasTable('insight_articles')) {
            $this->markTestSkipped('Needs a copy of the site database.');
        }
    }

    private function admin(): self
    {
        return $this->actingAs(User::factory()->create());
    }

    private function cta(string $description)
    {
        return $this->admin()->put(route('admin.insightpage.cta.update'), [
            'heading' => 'Learn from people', 'heading_accent' => 'who did it', 'description' => $description, 'is_active' => '1',
        ]);
    }

    public function test_formatted_text_with_numbers_and_symbols_saves(): void
    {
        $this->cta(self::RICH)->assertSessionHasNoErrors();
        $saved = InsightCtaCard::current()->description;
        $this->assertStringContainsString('250+ founders (2026)', $saved);
        $this->assertStringContainsString('<strong>counting</strong>', $saved);
    }

    public function test_very_long_text_saves(): void
    {
        $this->cta('<p>' . str_repeat('word ', 20000) . '</p>')->assertSessionHasNoErrors();
        $this->assertGreaterThan(90000, strlen(InsightCtaCard::current()->description));
    }

    public function test_empty_editor_fails_a_required_field(): void
    {
        $this->cta('<p><br></p>')->assertSessionHasErrors('description');
    }

    public function test_empty_editor_clears_an_optional_field(): void
    {
        $this->admin()->put(route('admin.program.help.update'), ['help_heading' => 'Any Questions?', 'help_description' => '<p><br></p>'])->assertSessionHasNoErrors();
        $this->assertNull(ProgramSection::current()->help_description);
    }

    public function test_seo_description_keeps_formatting_but_meta_tag_is_plain(): void
    {
        $this->admin()->put(route('admin.seo.update'), ['page' => 'home', 'meta_description' => '<p>Learn &amp; <strong>grow</strong></p>'])->assertSessionHasNoErrors();
        $this->assertStringContainsString('<strong>grow</strong>', SeoSetting::forPage('home')->meta_description);
        $this->get('/')->assertOk()->assertSee('<meta name="description" content="Learn &amp; grow">', false);
    }

    public function test_article_shows_formatting_and_excerpt_is_plain(): void
    {
        $a = InsightArticle::firstOrFail();
        $a->update(['description' => '<p>First <strong>one</strong>. Second. Third.</p><script>x</script>', 'seo_description' => null, 'is_active' => true]);
        $this->assertSame('First one. Second.', $a->fresh()->excerpt());
        $this->get(route('insights.show', $a))->assertOk()
            ->assertSee('<strong>one</strong>', false)->assertDontSee('<script>x</script>', false)
            ->assertSee('<meta name="description" content="First one. Second. Third.">', false);
    }
}
