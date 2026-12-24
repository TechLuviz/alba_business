{{-- FAQ section shown above the footer on every page (Admin > Site Settings > FAQ Section) --}}
@if($faqs->isNotEmpty())
    <section class="faq-section" id="faq" aria-labelledby="faqHeading">
        <div class="container">
            <div class="faq-head">
                @if($faqSection->eyebrow)<p class="faq-eyebrow"><span></span>{{ $faqSection->eyebrow }}<span></span></p>@endif
                <h2 id="faqHeading">{{ $faqSection->heading }}</h2>
                @if($faqSection->description)<div class="faq-intro rich">{!! \App\Support\RichText::html($faqSection->description) !!}</div>@endif
            </div>

            <div class="faq-list">
                @foreach($faqs as $faq)
                    {{-- the shared name keeps one answer open at a time --}}
                    <details class="faq-item" name="site-faq">
                        <summary>
                            <h3>{{ $faq->question }}</h3>
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </summary>
                        <div class="faq-answer rich">{!! \App\Support\RichText::html($faq->answer) !!}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif
