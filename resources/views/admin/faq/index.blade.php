@extends('admin.layout')

@section('title', 'FAQ Section')
@section('page_title', 'FAQ Section')
@section('breadcrumbs')
    <a href="{{ route('admin.banners.index') }}">Home</a>
    <span>&rsaquo;</span> Site Settings
    <span>&rsaquo;</span> FAQ Section
@endsection

@php($c = config('banner.faq'))

@section('content')
    <p class="hint">These questions and answers are shown just above the footer on every page of the website. The section stays hidden until there is at least one active FAQ.</p>

    <div class="split" style="grid-template-columns: minmax(0, 1fr) minmax(0, 1.45fr); align-items: start;">

        {{-- ==================== 1. Section Settings ==================== --}}
        <section class="card form-card" style="max-width: 100%;">
            <form method="POST" action="{{ route('admin.faq.settings.update') }}" data-live-validate novalidate>
                @csrf
                @method('PUT')

                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 8px;">
                    <h2 style="font-size: 1.15rem; font-weight: 700;">Section Settings</h2>
                    <div class="check" style="white-space: nowrap;">
                        <span style="font-weight: 600; font-size: .85rem;">Section Active</span>
                        <label class="switch">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $section->is_active))>
                            <i></i>
                        </label>
                    </div>
                </div>

                <label>Section Eyebrow Text
                    <input type="text" name="eyebrow" value="{{ old('eyebrow', $section->eyebrow) }}" maxlength="{{ $c['eyebrow_max'] }}" placeholder="FAQ" data-live="line">
                </label>

                <label>Main Heading *
                    <input type="text" name="heading" value="{{ old('heading', $section->heading) }}" required minlength="{{ $c['heading_min'] }}" maxlength="{{ $c['heading_max'] }}" placeholder="Frequently Asked Questions" data-live="line">
                </label>

                <label>Supporting Description
                    <textarea name="description" data-rich rows="3" placeholder="Optional short text under the heading.">{{ old('description', $section->description) }}</textarea>
                </label>

                <div style="margin-top: 12px;">
                    <button type="submit" class="btn red">Save Section Settings</button>
                </div>
            </form>
        </section>

        {{-- ==================== 2. FAQs ==================== --}}
        <section class="card panel" style="min-width: 0; overflow: hidden;">
            <div class="panel-head">
                <h2>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#e5321b" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .8-1 1.7M12 17h.01"/></svg>
                    FAQs ({{ $faqs->count() }})
                </h2>
                <div class="panel-tools">
                    <label class="toggle-all">
                        <span class="switch">
                            <input type="checkbox" data-toggle-all="{{ route('admin.faq.items.toggle-all') }}" data-group="faqs" @checked($faqs->isNotEmpty() && $faqs->every->is_active)>
                            <i></i>
                        </span> Toggle All
                    </label>
                    <button type="button" class="btn red" id="createFaqBtn">+ Add FAQ</button>
                </div>
            </div>

            <div style="overflow-x: auto; max-width: 100%;">
            <table class="tbl" style="min-width: 520px;">
                <thead>
                    <tr>
                        <th>S.N.</th>
                        <th>Question</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th class="r">Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($faqs as $i => $faq)
                    @php($answer = \App\Support\RichText::text($faq->answer))
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <strong class="strong ellipsis" style="display:block;" title="{{ $faq->question }}">{{ $faq->question }}</strong>
                            <small class="ellipsis" style="color: var(--muted); display:block;">{{ Str::limit($answer, 120) }}</small>
                        </td>
                        <td><span class="badge-gold">#{{ $faq->sort_order }}</span></td>
                        <td>
                            <label class="switch">
                                <input type="checkbox" data-toggle="{{ route('admin.faq.items.toggle', $faq) }}" data-group="faqs" @checked($faq->is_active)>
                                <i></i>
                            </label>
                        </td>
                        <td class="r actions">
                            <button type="button" class="act" title="View FAQ"
                                    data-view="{{ json_encode(['type' => 'text', 'title' => $faq->question, 'desc' => $answer]) }}">
                                @include('admin.partials.icon-eye')
                            </button>
                            <button type="button" class="act" title="Edit FAQ"
                                    data-edit-faq="{{ json_encode($faq->only('id', 'question', 'answer', 'sort_order', 'is_active')) }}">
                                @include('admin.partials.icon-edit')
                            </button>
                            <form method="POST" action="{{ route('admin.faq.items.destroy', $faq) }}" data-confirm="Delete this FAQ?">
                                @csrf
                                @method('DELETE')
                                <button class="act del" title="Delete">@include('admin.partials.icon-trash')</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">No FAQs created yet. Click "+ Add FAQ" to create one.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            </div>
        </section>
    </div>

    {{-- Create / edit drawer --}}
    <aside class="offcanvas" id="canvas-faq"
           data-store="{{ route('admin.faq.items.store') }}"
           data-update="{{ route('admin.faq.items.update', '__ID__') }}">
        <div class="canvas-head">
            <h3 class="canvas-title">Create FAQ</h3>
            <button type="button" class="canvas-close" data-close>&times;</button>
        </div>

        <form method="POST" class="canvas-body" novalidate>
            @csrf
            <input type="hidden" name="_method" value="POST">
            <input type="hidden" name="_id" value="">

            <label>Question *
                <input type="text" name="question" required maxlength="{{ $c['question_max'] }}" placeholder="e.g. How long is the programme?">
            </label>

            <label>Answer *
                <textarea name="answer" data-rich required rows="6" placeholder="Write the answer..."></textarea>
            </label>

            <div class="grid2">
                <label>Display Order (0-{{ $c['order_max'] }})
                    <input type="number" name="sort_order" min="0" max="{{ $c['order_max'] }}" value="0">
                </label>

                <div class="check end">
                    <span>FAQ Active</span>
                    <label class="switch">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <i></i>
                    </label>
                </div>
            </div>

            <div class="canvas-foot">
                <button type="submit" class="btn red">Save FAQ</button>
                <button type="button" class="btn ghost" data-close>Cancel</button>
            </div>
        </form>
    </aside>

    {{-- Preview modal --}}
    <div class="modal" id="viewModal">
        <div class="modal-box" style="overflow-wrap: anywhere;">
            <button type="button" class="canvas-close" data-close-modal>&times;</button>
            <div id="viewMedia"></div>
            <h3 id="viewTitle" style="padding-right: 32px;"></h3>
            <p id="viewDesc"></p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.querySelector('#canvas-faq form');
        const open = (title, data) => Admin.openForm('canvas-faq', { title, id: data.id, data });

        document.getElementById('createFaqBtn').onclick = () => open('Create FAQ', {
            question: '', answer: '', sort_order: {{ min(($faqs->max('sort_order') ?? 0) + 1, $c['order_max']) }}, is_active: true
        });
        document.querySelectorAll('[data-edit-faq]').forEach(b => {
            b.onclick = () => open('Edit FAQ', JSON.parse(b.dataset.editFaq));
        });

        // the shared admin script does not check this field, because questions may use any character
        document.addEventListener('submit', e => {
            const q = form.elements.question;
            if (e.target !== form || q.value.trim()) return;
            e.preventDefault();
            let err = q.closest('label').querySelector('.field-error');
            if (!err) { err = document.createElement('small'); err.className = 'field-error'; q.closest('label').appendChild(err); }
            err.textContent = 'Question is required.';
            q.classList.add('invalid');
            q.focus();
        });

        // the server refused the form: open the drawer again with what was typed
        @if($errors->any() && session()->hasOldInput('sort_order'))
            open({{ Js::from(old('_id') ? 'Edit FAQ' : 'Create FAQ') }}, {{ Js::from([
                'id' => old('_id'), 'question' => old('question'), 'answer' => old('answer'),
                'sort_order' => old('sort_order'), 'is_active' => (bool) old('is_active'),
            ]) }});
        @endif
    })();
</script>
@endpush
