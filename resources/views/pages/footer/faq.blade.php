<x-layout.app-layout>
<x-slot:title>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_title : $seo->meta_title_ar }}</x-slot:title>
    <x-slot:meta_title>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_title : $seo->meta_title_ar }}</x-slot:meta_title>
    <x-slot:meta_desc>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_desc : $seo->meta_desc_ar }}</x-slot:meta_desc>
    <x-slot:meta_keys>{{ $seo->meta_key }}</x-slot:meta_keys>
    <x-slot:html_code>{{ $seo->html_code }}</x-slot:html_code>

    <div class="container" style="padding:60px 20px; background:#fafafa;">
        <div style="max-width:1000px; margin:0 auto;">
            <h2 style="text-align:center; margin-top:75px; margin-bottom:40px; font-size:32px; font-weight:600; color:var(--color-primary);">{{ __('Frequently Asked Questions') }}</h2>
            
            <!-- "Who is Booking?" card -->
            <div class="faq-item" style="background:white; padding:25px 30px; margin-bottom:20px; border-radius:10px; transition:all 0.3s ease; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
                <div class="faq-question" style="display:flex; justify-content:space-between; align-items:center; cursor:pointer;">
                    <h4 style="margin:0; font-size:22px; font-weight:500; color:var(--color-primary);">{{ __('Who is Booking?') }}</h4>
                    <svg class="arrow-icon" style="width:20px; height:20px; transform:rotate(0deg); transition:transform 0.3s ease;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 9l-7 7-7-7"/></svg>
                </div>
                <div class="faq-answer" style="max-height:0; overflow:hidden; transition:max-height 0.3s ease-out, margin 0.3s ease;">
                    <p style="font-size:16px; line-height:1.7; color:#4b5563; margin:0; padding:12px 0;">
                        {{ __('Booking is a trade-mark and registered company') }}
                    </p>
                </div>
            </div>

            <!-- FAQ general questions -->
            @foreach ($faq_general as $key => $faq_generals)
                <div class="faq-item" style="background:white; padding:25px 30px; margin-bottom:20px; border-radius:10px; transition:all 0.3s ease; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
                    <div class="faq-question" style="display:flex; justify-content:space-between; align-items:center; cursor:pointer;">
                        <h3 style="margin:0; font-size:20px; font-weight:500; color:var(--color-primary);">
                            {{ Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $faq_generals->question_en : $faq_generals->question_ar }}
                        </h3>
                        <svg class="arrow-icon" style="width:20px; height:20px; transform:rotate(0deg); transition:transform 0.3s ease;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 9l-7 7-7-7"/></svg>
                    </div>
                    <div class="faq-answer" style="max-height:0; overflow:hidden; transition:max-height 0.3s ease-out, margin 0.3s ease;">
                        <p style="font-size:16px; line-height:1.7; color:#4b5563; margin:0; padding:12px 0;">
                            {!! Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $faq_generals->answer_en : $faq_generals->answer_ar !!}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-question');
            
            faqItems.forEach(item => {
                item.addEventListener('click', function() {
                    const parent = this.parentElement;
                    const answer = this.nextElementSibling;
                    const arrow = this.querySelector('.arrow-icon');
                    
                    // Toggle answer visibility with transition
                    if (answer.style.maxHeight === '0px' || !answer.style.maxHeight) {
                        answer.style.maxHeight = answer.scrollHeight + 'px';
                        answer.style.marginTop = '12px';
                        arrow.style.transform = 'rotate(180deg)';
                        parent.style.backgroundColor = '#f8fafc';
                    } else {
                        answer.style.maxHeight = '0px';
                        answer.style.marginTop = '0';
                        arrow.style.transform = 'rotate(0deg)';
                        parent.style.backgroundColor = 'white';
                    }
                });
            });
        });
    </script>
</x-layout.app-layout>
