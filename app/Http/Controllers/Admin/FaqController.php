<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqSection;
use App\Support\RichText;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    private const HEADING_PATTERN = '/^[A-Za-z0-9 .,\'&!?-]+$/D';

    public function index()
    {
        return view('admin.faq.index', [
            'section' => FaqSection::current(),
            'faqs' => Faq::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $c = config('banner.faq');
        $request->merge([
            'eyebrow' => $this->clean($request->input('eyebrow')),
            'heading' => $this->clean($request->input('heading')),
        ]);
        $message = 'The :attribute may only contain letters, numbers, spaces and . , \' - & ! ?';

        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', "max:{$c['eyebrow_max']}", 'regex:' . self::HEADING_PATTERN],
            'heading' => ['required', 'string', "min:{$c['heading_min']}", "max:{$c['heading_max']}", 'regex:' . self::HEADING_PATTERN],
            'description' => RichText::rule(false),
        ], [
            'eyebrow.regex' => $message,
            'heading.regex' => $message,
        ], [
            'eyebrow' => 'eyebrow text',
            'heading' => 'main heading',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        FaqSection::current()->fill($data)->save();

        return redirect()->route('admin.faq.index')->with('success', 'FAQ section settings saved successfully.');
    }

    public function store(Request $request)
    {
        Faq::create($this->validated($request));

        return redirect()->route('admin.faq.index')->with('success', 'FAQ created successfully.');
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->validated($request));

        return redirect()->route('admin.faq.index')->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faq.index')->with('success', 'FAQ deleted successfully.');
    }

    public function toggle(Request $request, Faq $faq)
    {
        $faq->update(['is_active' => $request->boolean('is_active')]);

        return response()->json(['is_active' => $faq->is_active]);
    }

    public function toggleAll(Request $request)
    {
        $active = $request->boolean('is_active');
        Faq::query()->update(['is_active' => $active]);

        return response()->json(['is_active' => $active]);
    }

    private function validated(Request $request): array
    {
        $c = config('banner.faq');
        $request->merge(['question' => $this->clean($request->input('question'))]);

        $data = $request->validate([
            'question' => ['required', 'string', "max:{$c['question_max']}"],
            'answer' => RichText::rule(true),
            'sort_order' => ['nullable', 'integer', 'min:0', "max:{$c['order_max']}"],
        ], [], ['sort_order' => 'display order']);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function clean(mixed $v): ?string
    {
        $v = is_string($v) ? trim(preg_replace('/\s+/u', ' ', $v) ?? '') : '';

        return $v === '' ? null : $v;
    }
}
