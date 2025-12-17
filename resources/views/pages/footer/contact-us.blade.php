<x-layout.app-layout>
    <x-slot:title>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_title : $seo->meta_title_ar }}</x-slot:title>
    <x-slot:meta_title>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_title : $seo->meta_title_ar }}</x-slot:meta_title>
    <x-slot:meta_desc>{{  Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale() === 'en' ? $seo->meta_desc : $seo->meta_desc_ar }}</x-slot:meta_desc>
    <x-slot:meta_keys>{{ $seo->meta_key }}</x-slot:meta_keys>
    <x-slot:html_code>{{ $seo->html_code }}</x-slot:html_code>

    <div style="background: linear-gradient(180deg, #fafafa 0%, #ffffff 100%); padding: 80px 20px;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="text-align: center; margin-bottom: 60px; margin-top:50px; font-size: 42px; font-weight: 700; color: var(--color-primary); position: relative;">
                {{ __('Contact Us') }}
                <span style="display: block; width: 80px; height: 4px; background: var(--color-primary); margin: 15px auto 0;"></span>
            </h2>

            <div style="display: flex; flex-wrap: wrap; gap: 40px; margin-bottom: 60px;">
                <!-- Contact Info Section -->
                <div style="flex: 1; min-width: 300px;">
                    <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                        
                        <h3 style="font-size: 28px; font-weight: 600; color: var(--color-primary); margin-bottom: 20px; text-align: center;">
                            {{ __('Get in Touch') }}
                        </h3>
                        
                        <p style="text-align: center; color: #666; margin-bottom: 30px; font-size: 16px;">
                            {{ __('Contact us for more information') }}
                        </p>

                        <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px;">
                            <a href="tel:{{ $number }}" style="display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #666; transition: transform 0.3s ease;">
                                <div style="background: #f8fafc; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="var(--color-primary)" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                                        <path d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                                    </svg>
                                </div>
                                <span style="font-size: 14px;">{{ $number }}</span>
                            </a>

                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" style="display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #666; transition: transform 0.3s ease;">
                                <div style="background: #f8fafc; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="var(--color-primary)" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                                        <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>
                                    </svg>
                                </div>
                                <span style="font-size: 14px;">{{ $address }}</span>
                            </a>

                            <a href="mailto:{{ $email }}" style="display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #666; transition: transform 0.3s ease;">
                                <div style="background: #f8fafc; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="var(--color-primary)" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                                        <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z"/>
                                    </svg>
                                </div>
                                <span style="font-size: 14px;">{{ $email }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form Section -->
                <!-- <div style="flex: 1; min-width: 300px;">
                    <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                        <h3 style="font-size: 24px; font-weight: 600; color: var(--color-primary); margin-bottom: 30px; text-align: center;">
                            {{ __('Send Us Your Inquiry') }}
                        </h3>

                        <form action="{{ Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeURL('contact-us') }}" method="post">
                            @csrf
                            <input type="hidden" id="g_token" name="g_token" value="">

                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; color: #4b5563; font-size: 14px;">{{ __('Name') }}</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="{{ __('Please enter your full name') }}" 
                                       style="width: 100%; padding: 12px 16px; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: border-color 0.3s ease;">
                                @error('first_name')
                                    <span style="color: var(--color-primary); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div style="margin-bottom: 20px;">
                                <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                                    <label style="display: flex; align-items: center; cursor: pointer;">
                                        <input type="radio" name="app_type" value="1" checked style="margin-right: 8px;">
                                        <span style="font-size: 14px; color: #4b5563;">{{ __('Individual') }}</span>
                                    </label>
                                    <label style="display: flex; align-items: center; cursor: pointer;">
                                        <input type="radio" name="app_type" value="2" style="margin-right: 8px;">
                                        <span style="font-size: 14px; color: #4b5563;">{{ __('Company') }}</span>
                                    </label>
                                </div>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; color: #4b5563; font-size: 14px;">{{ __('Email') }}</label>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('Please enter your email') }}"
                                       style="width: 100%; padding: 12px 16px; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: border-color 0.3s ease;">
                                @error('email')
                                    <span style="color: var(--color-primary); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; color: #4b5563; font-size: 14px;">{{ __('Subject') }}</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="{{ __('Please enter subject here') }}"
                                       style="width: 100%; padding: 12px 16px; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: border-color 0.3s ease;">
                                @error('subject')
                                    <span style="color: var(--color-primary); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div style="margin-bottom: 30px;">
                                <label style="display: block; margin-bottom: 8px; color: #4b5563; font-size: 14px;">{{ __('How can we help you?') }}</label>
                                <textarea name="body" rows="5" placeholder="{{ __('Please make sure the characters less than 500') }}"
                                          style="width: 100%; padding: 12px 16px; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; outline: none; transition: border-color 0.3s ease; resize: vertical;">{{ old('body') }}</textarea>
                                @error('body')
                                    <span style="color: var(--color-primary); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                                @enderror
                            </div>

                            @if(session()->has('message'))
                                <div style="text-align: center; margin-bottom: 20px; padding: 12px; background: #f0fdf4; color: var(--color-primary); border-radius: 10px;">
                                    {{ session()->get('message') }}
                                </div>
                            @endif

                            <button type="submit" style="width: 100%; padding: 14px 28px; background: var(--color-primary); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 500; cursor: pointer; transition: opacity 0.3s ease;">
                                {{ __("Send") }}
                            </button>
                        </form>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</x-layout.app-layout>
