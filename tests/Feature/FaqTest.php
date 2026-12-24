<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\FaqSection;
use App\Models\InsightArticle;
use App\Models\ProgramCard;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // see RichDescriptionsTest: DB_CONNECTION=mysql DB_DATABASE=<copy> php artisan test
        if (! Schema::hasTable('faqs') || ! Schema::hasTable('insight_articles')) {
            $this->markTestSkipped('Needs a copy of the site database.');
        }
        Faq::query()->delete();
        FaqSection::current()->fill(['is_active' => true])->save();
    }

    private function admin(): self
    {
        return $this->actingAs(User::factory()->create());
    }

    private function faq(array $data = []): Faq
    {
        return Faq::create($data + ['question' => 'Is there a fee in 2027?', 'answer' => '<p>Yes, <strong>a small one</strong>.</p>', 'sort_order' => 1, 'is_active' => true]);
    }

    public function test_admin_can_create_edit_and_delete(): void
    {
        $this->admin()->post(route('admin.faq.items.store'), ['question' => ' Is it 100% online?  (yes/no) ', 'answer' => '<p>Yes<script>x</script></p>', 'is_active' => '1'])
            ->assertSessionHasNoErrors();
        $faq = Faq::firstOrFail();
        $this->assertSame('Is it 100% online? (yes/no)', $faq->question);
        $this->assertStringNotContainsString('script', $faq->answer);
        $this->assertSame(0, $faq->sort_order);

        $this->put(route('admin.faq.items.update', $faq), ['question' => 'Changed?', 'answer' => 'New', 'sort_order' => 4])->assertSessionHasNoErrors();
        $this->assertSame(['Changed?', 4, false], array_values($faq->fresh()->only('question', 'sort_order', 'is_active')));

        $this->delete(route('admin.faq.items.destroy', $faq));
        $this->assertSame(0, Faq::count());
    }

    public function test_question_and_answer_are_required(): void
    {
        $this->admin()->post(route('admin.faq.items.store'), ['question' => ' ', 'answer' => '<p><br></p>'])->assertSessionHasErrors(['question', 'answer']);
        $this->post(route('admin.faq.items.store'), ['question' => str_repeat('a', 301), 'answer' => 'x'])->assertSessionHasErrors('question');
    }

    public function test_admin_page_loads_and_keeps_refused_text(): void
    {
        $this->faq(['question' => "What's </script> \"this\"?"]);
        $this->admin()->get(route('admin.faq.index'))->assertOk()->assertSee('data-edit-faq')->assertDontSee("What's </script>", false);

        $this->from(route('admin.faq.index'))->followingRedirects()
            ->post(route('admin.faq.items.store'), ['question' => 'Typed question', 'answer' => '', 'sort_order' => 1])
            ->assertOk()->assertSee('The answer field is required.')->assertSee('Typed question');
    }

    public function test_guests_cannot_manage_faqs(): void
    {
        $this->get(route('admin.faq.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.faq.items.store'), ['question' => 'a', 'answer' => 'b'])->assertRedirect();
        $this->assertSame(0, Faq::count());
    }

    public function test_shown_once_before_the_footer_on_every_page(): void
    {
        $this->faq();
        $urls = array_map('route', ['home', 'about', 'contact', 'programs.index', 'insights', 'privacy', 'terms', 'sitemap']);
        $urls[] = route('programs.show', ProgramCard::where('is_active', true)->firstOrFail());
        $urls[] = route('insights.show', InsightArticle::where('is_active', true)->firstOrFail());
        foreach ($urls as $url) {
            $html = $this->get($url)->assertOk()->assertSeeInOrder(['id="faq"', 'Is there a fee in 2027?', '<strong>a small one</strong>', '<footer class="site-footer"'], false)->getContent();
            $this->assertSame(1, substr_count($html, 'id="faq"'), $url);
        }
    }

    public function test_order_and_visibility(): void
    {
        $this->faq(['question' => 'Second?', 'sort_order' => 2]);
        $first = $this->faq(['question' => 'First?']);
        $this->faq(['question' => 'Hidden?', 'is_active' => false]);
        $this->get('/contact')->assertSeeInOrder(['First?', 'Second?'])->assertDontSee('Hidden?');

        $this->admin()->patchJson(route('admin.faq.items.toggle', $first), ['is_active' => false])->assertOk();
        $this->get('/contact')->assertDontSee('First?');

        $this->put(route('admin.faq.settings.update'), ['heading' => 'Any Questions?'])->assertSessionHasNoErrors();
        $this->get('/contact')->assertDontSee('id="faq"', false);
    }

    public function test_section_is_hidden_without_faqs(): void
    {
        $this->get('/contact')->assertOk()->assertDontSee('id="faq"', false);
    }
}
