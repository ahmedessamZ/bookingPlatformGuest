<x-layout.app-layout>
    <x-slot:title>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_title : $seo->meta_title_ar }}</x-slot:title>
    <x-slot:meta_title>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_title : $seo->meta_title_ar }}</x-slot:meta_title>
    <x-slot:meta_desc>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_desc : $seo->meta_desc_ar }}</x-slot:meta_desc>
    <x-slot:meta_keys>{{ $seo->meta_key }}</x-slot:meta_keys>
    <x-slot:html_code>{{ $seo->html_code }}</x-slot:html_code>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    
    <style>
        .partners-carousel .owl-item img {
            max-width: 150px;
            height: 80px;
            object-fit: contain;
            margin: 0 auto;
            transition: transform 0.3s ease;
        }
        .partners-carousel .owl-item:hover img {
            transform: scale(1.05);
        }
        .partners-carousel .owl-nav button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 50% !important;
            background: white !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
            transition: all 0.3s ease;
        }
        .partners-carousel .owl-nav button:hover {
            background: var(--color-primary) !important;
            color: white !important;
        }
        .partners-carousel .owl-prev { left: -20px; }
        .partners-carousel .owl-next { right: -20px; }
        .about-image {
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .about-image:hover {
            transform: translateY(-5px);
        }
    </style>

    <div style="background: linear-gradient(180deg, #fafafa 0%, #ffffff 100%);">
        <div style="max-width:1200px; margin:0 auto; padding:80px 20px;">
            <h2 style="text-align:center; margin-bottom:60px; margin-top: 30px; font-size:42px; font-weight:700; color:var(--color-primary); position:relative;">
                {{ __('About Us') }}
                <span style="display:block; width:80px; height:4px; background:var(--color-primary); margin:15px auto 0;"></span>
            </h2>

            <div style="display:flex; flex-wrap:wrap; gap:40px; margin-bottom:60px;">
                <div style="flex:1; min-width:300px;">
                    <img class="about-image" src="{{ asset('images/aboutus.png') }}" style="width:100%; height:auto; object-fit:cover;">
                </div>
                
                <div style="flex:1; min-width:300px;">
                    @foreach($abouts as $about)
                    <div class="about-item" style="background:white; padding:25px 30px; margin-bottom:20px; border-radius:10px; transition:all 0.3s ease; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
                        <div class="about-question" style="display:flex; justify-content:space-between; align-items:center; cursor:pointer;">
                            <h3 style="margin:0; font-size:24px; font-weight:600; color:var(--color-primary);">
                                {{ (Config::get('app.locale') == 'en') ? $about->title_en : $about->title_ar }}
                            </h3>
                            <svg class="arrow-icon" style="width:20px; height:20px; transform:rotate(0deg); transition:transform 0.3s ease;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 9l-7 7-7-7"/></svg>
                        </div>
                        <div class="about-answer" style="max-height:0; overflow:hidden; transition:max-height 0.3s ease-out, margin 0.3s ease;">
                            <p style="font-size:16px; line-height:1.8; color:#666; margin:0; padding:12px 0;">
                                {!! (Config::get('app.locale') == 'en') ? $about->description_en : $about->description_ar !!}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($latest)
            <div style="background:white; border-radius:20px; padding:40px; box-shadow:0 5px 20px rgba(0,0,0,0.05); margin:40px 0;">
                <h3 style="font-size:24px; font-weight:600; color:var(--color-primary); margin-bottom:20px;">
                    {{ (Config::get('app.locale') == 'en') ? $latest->title_en : $latest->title_ar }}
                </h3>
                <p style="font-size:16px; line-height:1.8; color:#666;">
                    {!! (Config::get('app.locale') == 'en') ? $latest->description_en : $latest->description_ar !!}
                </p>
            </div>
            @endif

            @if($partners->count() > 0)
            <div style="margin-top:80px;">
                <h2 style="text-align:center; font-size:32px; font-weight:600; color:var(--color-primary); margin-bottom:40px;">
                    {{ __('Our Partners') }}
                    <span style="display:block; width:60px; height:3px; background:var(--color-primary); margin:15px auto 0;"></span>
                </h2>
                
                <div style="padding:20px 40px; background:white; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.05);">
                    <div class="owl-carousel owl-theme partners-carousel">
                        @foreach($partners as $partner)
                        <div class="item">
                            <a href="{{ $partner->url }}" target="_blank" style="display:block; padding:15px;">
                                <img src="{{ $partner->getFirstMediaUrl('partner') ?: asset('images/placeholder.png') }}"
                                     alt="{{ $partner->title }}"
                                     onerror="this.onerror=null; this.src='{{ asset('images/placeholder.png') }}';">
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.partners-carousel').owlCarousel({
                rtl: $('html').attr('dir') === 'rtl',
                loop: true,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 5000,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                responsive: {
                    0: { items: 1 },
                    600: { items: 3 },
                    1000: { items: 5 }
                }
            });

            // Add collapsible functionality for about sections
            const aboutItems = document.querySelectorAll('.about-question');
            
            aboutItems.forEach(item => {
                item.addEventListener('click', function() {
                    const parent = this.parentElement;
                    const answer = this.nextElementSibling;
                    const arrow = this.querySelector('.arrow-icon');
                    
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
