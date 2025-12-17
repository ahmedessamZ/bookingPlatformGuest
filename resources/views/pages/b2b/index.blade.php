<x-layout.app-layout>

    @section('page-title', __('Booking') . ' | ' . __('Business services Page'))

    @section('meta-data')
        <meta name="description" content="Booking B2b Page">
    @endsection
    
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
    
    <!-- All Venue -->
    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-32">
        

        @if($partners->count() > 0)
            <div style="margin-top:80px;">
                <h2 style="text-align:center; font-size:32px; font-weight:600; color:var(--color-dark); margin-bottom:40px;">
                    {{ __('Trusted by') }}
                    <p class="text-black text-md mt-3">
                        {{ __('At The Bookings, we believe in the power of collaboration. Our success is built upon the strong partnerships we\'ve') }}
                    </p>
                    <span style="display:block; width:60px; height:3px; background:var(--color-primary); margin:15px auto 0;"></span>
                </h2>
                
                <div style="padding:20px 40px; background:white; border-radius:15px;">
                    <div class="owl-carousel owl-theme partners-carousel">
                        @foreach($partners as $partner)
                        <div class="item">
                            <a href="{{ $partner->url }}" target="_blank" style="display:block; padding:15px;">
                                <img src="{{ $partner->getFirstMediaUrl('partner') }}" alt="{{ $partner->title }}"
                                onerror="this.onerror=null; this.src='{{ asset('images/placeholder.png') }}';">
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

       
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold"> {{ __('Venues') }} </h2>
                <p class="text-black text-md mt-3">
                    {{ __('Discover how innovation and creativity drive meaningful change') }}
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach (array_slice($venues['experiences'], 0, 3) as $venue)
                <div class="bg-white rounded-lg overflow-hidden flex flex-col h-full">
                    <div class="w-full mb-2">
                        <a href="{{ route('b2b.show', $venue['slug']) }}">
                            <img src="{{ $venue['image']['path'] ?? asset('images/placeholder.png') }}"
                                alt="{{ $venue['title'] }}" class="w-full h-80 object-cover rounded-xl">
                        </a>
                    </div>

                    <div class="flex flex-col h-full">
                        <div class="grow text-center">
                            <a href="{{ route('b2b.show', $venue['slug']) }}" class="hover:text-blue-600">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2 line-clamp-2">
                                    {{ $venue['title'] }}
                                </h3>
                            </a>
                        </div>

                        <div class="pt-4 mt-auto">
                            <div class="flex items-center justify-center">
                                <button 
                                    type="button"
                                    class="bg-primary text-white px-6 py-2 rounded-full hover:bg-primary/90 transition-colors cursor-pointer request-btn"
                                    data-slug="{{ $venue['slug'] }}" 
                                    data-type="Venues">
                                    {{ __('Send Request') }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('b2b.list', 'venues') }}" class="inline-block text-gray-900 text-lg font-medium border-b-2 border-gray-900 hover:text-primary hover:border-primary transition-all">
                    {{ __('See More') }}
                    <span class="inline-block ml-1">→</span>
                </a>
            </div>
        </div>
    </div>
    <!-- All Venue -->

    <!-- All Experience -->
    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold"> {{ __('Experiences') }} </h2>
            <p class="text-black text-md mt-3">
                {{ __('Discover how innovation and creativity drive meaningful change') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach (array_slice($experiences['experiences'], 0, 3) as $experience)
                <div class="bg-white rounded-lg overflow-hidden flex flex-col h-full">
                    <div class="w-full mb-2">
                        <a href="{{ route('b2b.show', $experience['slug']) }}">
                            <img src="{{ $experience['image']['path'] ?? asset('images/placeholder.png') }}"
                                alt="{{ $experience['title'] }}" class="w-full h-80 object-cover rounded-xl">
                        </a>
                    </div>

                    <div class="flex flex-col h-full">
                        <div class="grow text-center">
                            <a href="{{ route('b2b.show', $experience['slug']) }}" class="hover:text-blue-600">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2 line-clamp-2">
                                    {{ $experience['title'] }}
                                </h3>
                            </a>
                        </div>

                        <div class="pt-4 mt-auto">
                            <div class="flex items-center justify-center">
                                <button 
                                    type="button"
                                    class="bg-primary text-white px-6 py-2 rounded-full hover:bg-primary/90 transition-colors cursor-pointer request-btn"
                                    data-slug="{{ $experience['slug'] }}" 
                                    data-type="Experiences">
                                    {{ __('Send Request') }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('b2b.list', 'experiences') }}" class="inline-block text-gray-900 text-lg font-medium border-b-2 border-gray-900 hover:text-primary hover:border-primary transition-all">
                {{ __('See More') }}
                <span class="inline-block ml-1">→</span>
            </a>
        </div>
    </div>
    <!-- All Experience -->

    <!-- All Experience -->
    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold"> {{ __('Customized Trips') }} </h2>
            <p class="text-black text-md mt-3">
                {{ __('Discover how innovation and creativity drive meaningful change') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach (array_slice($trips['experiences'], 0, 3) as $trip)
                <div class="bg-white rounded-lg overflow-hidden flex flex-col h-full">
                    <div class="w-full mb-2">
                        <a href="{{ route('b2b.show', $trip['slug']) }}">
                            <img src="{{ $trip['image']['path'] ?? asset('images/placeholder.png') }}"
                                alt="{{ $trip['title'] }}" class="w-full h-80 object-cover rounded-xl">
                        </a>
                    </div>

                    <div class="flex flex-col h-full">
                        <div class="grow text-center">
                            <a href="{{ route('b2b.show', $trip['slug']) }}" class="hover:text-blue-600">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2 line-clamp-2">
                                    {{ $trip['title'] }}
                                </h3>
                            </a>
                        </div>

                        <div class="pt-4 mt-auto">
                            <div class="flex items-center justify-center">
                                <button 
                                type="button"
                                class="bg-primary text-white px-6 py-2 rounded-full hover:bg-primary/90 transition-colors cursor-pointer request-btn"
                                data-slug="{{ $trip['slug'] }}" 
                                data-type="Customized Trips">
                                {{ __('Send Request') }}
                            </button>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('b2b.list', 'trips') }}" class="inline-block text-gray-900 text-lg font-medium border-b-2 border-gray-900 hover:text-primary hover:border-primary transition-all">
                {{ __('See More') }}
                <span class="inline-block ml-1">→</span>
            </a>
        </div>
    </div>
    <!-- All Experience -->

    <x-b2b.request-modal />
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