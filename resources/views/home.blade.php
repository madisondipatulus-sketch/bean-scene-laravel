@extends('layouts.app')

@section('title', 'Bean Scene Madison – Finest Coffee Experience')

@section('content')

    {{-- ===================== HERO ===================== --}}
    <section class="hero" id="hero">
        <div class="hero__bg-overlay"></div>
        <div class="hero__coffee-splash hero__coffee-splash--left"></div>
        <div class="hero__coffee-splash hero__coffee-splash--right"></div>

        <div class="container hero__inner">
            <div class="hero__text" data-animate="fade-up">
                <p class="hero__tagline">Welcome to</p>
                <h1 class="hero__title">Coffee</h1>
                <p class="hero__desc">
                    Discover the art of the perfect brew. Sourced from the world's finest farms,
                    roasted to perfection, served with passion — every cup tells a story.
                </p>
                <div class="hero__actions">
                    <a href="#blends" class="btn btn--gold">Explore Menu</a>
                    <a href="#discover" class="btn btn--outline-white">Learn More</a>
                </div>
            </div>

            <div class="hero__image" data-animate="fade-left">
                <div class="hero__img-wrap">
                    <div class="hero__img-circle"></div>
                    <img src="{{ asset('images/hero-coffee.png') }}"
                         alt="A perfectly brewed cup of coffee"
                         class="hero__img"
                         onerror="this.style.display='none'" />
                    {{-- SVG Fallback illustration --}}
                    <div class="hero__img-fallback">
                        <svg viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="150" cy="150" r="120" fill="rgba(196,139,56,0.15)" stroke="rgba(196,139,56,0.4)" stroke-width="2"/>
                            <ellipse cx="150" cy="185" rx="80" ry="55" fill="#3d1f0a"/>
                            <ellipse cx="150" cy="175" rx="75" ry="50" fill="#5a2d0c"/>
                            <ellipse cx="150" cy="168" rx="65" ry="42" fill="#2c1205"/>
                            <ellipse cx="150" cy="165" rx="60" ry="38" fill="#1a0a03"/>
                            <ellipse cx="150" cy="163" rx="55" ry="33" fill="#0d0503" opacity="0.9"/>
                            <ellipse cx="150" cy="162" rx="52" ry="30" fill="#c48b38" opacity="0.15"/>
                            <rect x="110" y="220" width="80" height="12" rx="6" fill="#3d1f0a"/>
                            <rect x="105" y="230" width="90" height="8" rx="4" fill="#2c1205"/>
                            <path d="M225 175 Q240 165 235 145 Q230 125 220 130" stroke="#c48b38" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <path d="M150 100 Q155 80 148 65" stroke="rgba(255,255,255,0.3)" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <path d="M165 105 Q175 82 165 68" stroke="rgba(255,255,255,0.2)" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero__scroll-hint">
            <span>Scroll</span>
            <div class="hero__scroll-line"></div>
        </div>
    </section>

    {{-- ===================== DISCOVER ===================== --}}
    <section class="discover" id="discover">
        <div class="container discover__inner">
            <div class="discover__image" data-animate="fade-right">
                <div class="discover__img-wrap">
                    <img src="{{ asset('images/coffee-beans.png') }}"
                         alt="Fresh coffee beans"
                         onerror="this.style.display='none'" />
                    <div class="discover__img-fallback">
                        <svg viewBox="0 0 400 350" xmlns="http://www.w3.org/2000/svg">
                            {{-- Coffee Beans cluster --}}
                            @for ($i = 0; $i < 20; $i++)
                                <ellipse
                                    cx="{{ 80 + ($i % 5) * 55 + ($i % 3) * 15 }}"
                                    cy="{{ 60 + floor($i / 5) * 65 + ($i % 4) * 10 }}"
                                    rx="22" ry="14"
                                    fill="#6b3a1f"
                                    transform="rotate({{ $i * 37 }}, {{ 80 + ($i % 5) * 55 + ($i % 3) * 15 }}, {{ 60 + floor($i / 5) * 65 + ($i % 4) * 10 }})"
                                    opacity="{{ 0.7 + ($i % 4) * 0.08 }}"
                                />
                                <path
                                    d="M{{ 80 + ($i % 5) * 55 + ($i % 3) * 15 - 5 }} {{ 60 + floor($i / 5) * 65 + ($i % 4) * 10 }} Q{{ 80 + ($i % 5) * 55 + ($i % 3) * 15 }} {{ 60 + floor($i / 5) * 65 + ($i % 4) * 10 - 10 }} {{ 80 + ($i % 5) * 55 + ($i % 3) * 15 + 5 }} {{ 60 + floor($i / 5) * 65 + ($i % 4) * 10 }}"
                                    stroke="#3d1f0a" stroke-width="1.5" fill="none"
                                    transform="rotate({{ $i * 37 }}, {{ 80 + ($i % 5) * 55 + ($i % 3) * 15 }}, {{ 60 + floor($i / 5) * 65 + ($i % 4) * 10 }})"
                                />
                            @endfor
                        </svg>
                    </div>
                </div>
            </div>

            <div class="discover__text" data-animate="fade-left">
                <span class="section-eyebrow">Our Story</span>
                <h2 class="section-title">Discover the<br><em>Best Coffee</em></h2>
                <p class="discover__desc">
                    At Bean Scene Madison, we believe coffee is more than a beverage — it's a ritual,
                    a moment of pure pleasure, a connection to something greater. Our master roasters
                    travel the world sourcing only the finest single-origin beans, then craft each
                    blend with meticulous attention to flavor, aroma, and body.
                </p>
                <p class="discover__desc">
                    From the highlands of Ethiopia to the volcanic soils of Guatemala,
                    every bean carries its own unique story. We bring those stories to your cup.
                </p>
                <a href="#blends" class="btn btn--gold">Explore Our Menu</a>
            </div>
        </div>
    </section>

    {{-- ===================== BLENDS / MENU ===================== --}}
    <section class="blends" id="blends">
        <div class="blends__bg-splash"></div>
        <div class="container">
            <div class="section-header" data-animate="fade-up">
                <span class="section-eyebrow section-eyebrow--light">Our Selection</span>
                <h2 class="section-title section-title--light">Enjoy a New Blend<br>of <em>Coffee Style</em></h2>
                <p class="section-subtitle">Each cup is a masterpiece. Explore our curated selection of exceptional brews.</p>
            </div>

            <div class="blends__grid" data-animate="fade-up" data-delay="200">
                @foreach ($coffeeBlends as $index => $blend)
                    <div class="blend-card" style="animation-delay: {{ $index * 100 }}ms">
                        <div class="blend-card__img-wrap">
                            <img src="{{ asset('images/coffee/' . $blend['image'] . '.png') }}"
                                 alt="{{ $blend['name'] }}"
                                 class="blend-card__img"
                                 onerror="this.style.display='none'" />
                            <div class="blend-card__img-fallback">
                                @if($blend['image'] === 'cappuccino')
                                    <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg"><circle cx="60" cy="60" r="55" fill="#f5e6c8"/><circle cx="60" cy="60" r="40" fill="#c48b38" opacity="0.3"/><circle cx="60" cy="60" r="30" fill="#8b5a2b"/><circle cx="60" cy="60" r="20" fill="#4a2c0a"/><ellipse cx="52" cy="55" rx="8" ry="5" fill="rgba(255,255,255,0.2)" transform="rotate(-20 52 55)"/></svg>
                                @elseif($blend['image'] === 'latte')
                                    <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg"><circle cx="60" cy="60" r="55" fill="#e8d5b0"/><circle cx="60" cy="60" r="42" fill="#d4a96a" opacity="0.4"/><circle cx="60" cy="60" r="32" fill="#8b6914"/><path d="M40 60 Q60 40 80 60 Q60 80 40 60" fill="rgba(255,255,255,0.4)"/></svg>
                                @elseif($blend['image'] === 'coldbrew')
                                    <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg"><rect x="35" y="20" width="50" height="80" rx="8" fill="#1a0a03"/><rect x="40" y="25" width="40" height="70" rx="6" fill="#2c1205"/><rect x="38" y="15" width="44" height="10" rx="3" fill="#4a2c0a"/><circle cx="60" cy="55" r="15" fill="rgba(196,139,56,0.2)"/><line x1="70" y1="25" x2="90" y2="40" stroke="#c48b38" stroke-width="2"/></svg>
                                @else
                                    <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg"><rect x="40" y="40" width="40" height="30" rx="4" fill="#2c1205"/><rect x="42" y="42" width="36" height="26" rx="3" fill="#0d0503"/><ellipse cx="60" cy="42" rx="18" ry="4" fill="#3d1f0a"/><path d="M80 55 Q90 50 88 42" stroke="#c48b38" stroke-width="2.5" fill="none" stroke-linecap="round"/><ellipse cx="60" cy="70" rx="20" ry="5" fill="#3d1f0a"/></svg>
                                @endif
                            </div>
                        </div>
                        <div class="blend-card__body">
                            <h3 class="blend-card__name">{{ $blend['name'] }}</h3>
                            <p class="blend-card__desc">{{ $blend['desc'] }}</p>
                            <div class="blend-card__footer">
                                <span class="blend-card__price">${{ number_format($blend['price'], 2) }}</span>
                                <a href="#" class="btn btn--gold btn--sm">Order Now</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== FEATURES / WHY US ===================== --}}
    <section class="features" id="features">
        <div class="container">
            <div class="section-header" data-animate="fade-up">
                <span class="section-eyebrow">Our Promise</span>
                <h2 class="section-title">Why Are We <em>Different?</em></h2>
                <p class="section-subtitle section-subtitle--dark">We don't just serve coffee — we serve an experience.<br>Here's what sets us apart.</p>
            </div>

            <div class="features__grid" data-animate="fade-up" data-delay="200">
                @foreach ($features as $index => $feature)
                    <div class="feature-card" style="animation-delay: {{ $index * 100 }}ms">
                        <div class="feature-card__icon-wrap">
                            @if($feature['icon'] === 'ingredient')
                                <svg class="feature-card__icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="24" cy="24" r="22" stroke="currentColor" stroke-width="1.5" opacity="0.3"/>
                                    <ellipse cx="24" cy="24" rx="9" ry="6" fill="currentColor" opacity="0.8" transform="rotate(-20 24 24)"/>
                                    <path d="M15 24 Q24 16 33 24" stroke="currentColor" stroke-width="1.5" fill="none" transform="rotate(-20 24 24)"/>
                                    <ellipse cx="24" cy="24" rx="9" ry="6" fill="currentColor" opacity="0.5" transform="rotate(40 24 24)"/>
                                    <path d="M15 24 Q24 16 33 24" stroke="rgba(255,255,255,0.5)" stroke-width="1.5" fill="none" transform="rotate(40 24 24)"/>
                                </svg>
                            @elseif($feature['icon'] === 'quality')
                                <svg class="feature-card__icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <polygon points="24,4 29,18 44,18 32,27 37,42 24,33 11,42 16,27 4,18 19,18" stroke="currentColor" stroke-width="1.5" fill="currentColor" fill-opacity="0.2"/>
                                    <polygon points="24,10 28,20 39,20 30,26 34,38 24,31 14,38 18,26 9,20 20,20" fill="currentColor" opacity="0.7"/>
                                </svg>
                            @elseif($feature['icon'] === 'variety')
                                <svg class="feature-card__icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="24" cy="24" r="10" stroke="currentColor" stroke-width="1.5" fill="currentColor" fill-opacity="0.15"/>
                                    <circle cx="24" cy="12" r="5" fill="currentColor" opacity="0.7"/>
                                    <circle cx="35" cy="30" r="5" fill="currentColor" opacity="0.7"/>
                                    <circle cx="13" cy="30" r="5" fill="currentColor" opacity="0.7"/>
                                    <line x1="24" y1="14" x2="24" y2="22" stroke="currentColor" stroke-width="1.5"/>
                                    <line x1="31" y1="28" x2="26" y2="25" stroke="currentColor" stroke-width="1.5"/>
                                    <line x1="17" y1="28" x2="22" y2="25" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                            @else
                                <svg class="feature-card__icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="24" cy="24" r="18" stroke="currentColor" stroke-width="1.5" fill="currentColor" fill-opacity="0.1"/>
                                    <path d="M17 24 L22 29 L31 19" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M24 8 L24 12 M24 36 L24 40 M8 24 L12 24 M36 24 L40 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.4"/>
                                </svg>
                            @endif
                        </div>
                        <h3 class="feature-card__title">{{ $feature['title'] }}</h3>
                        <p class="feature-card__desc">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="features__cta" data-animate="fade-up">
                <a href="#discover" class="btn btn--gold">Get Started Today</a>
            </div>
        </div>
    </section>

    {{-- ===================== CTA BANNER ===================== --}}
    <section class="cta-banner" id="morning">
        <div class="cta-banner__bg-overlay"></div>
        <div class="cta-banner__splash"></div>
        <div class="container cta-banner__inner">
            <div class="cta-banner__text" data-animate="fade-right">
                <span class="section-eyebrow section-eyebrow--light">Start Your Day Right</span>
                <h2 class="cta-banner__title">Get a Chance to Have<br>an <em>Amazing Morning</em></h2>
                <p class="cta-banner__desc">
                    Wake up to the aroma of freshly brewed coffee. Visit us before 10 AM and
                    enjoy a complimentary pastry with every coffee order. Because every great
                    day starts with the perfect cup.
                </p>
                <a href="#blends" class="btn btn--gold">See Our Menu</a>
            </div>

            <div class="cta-banner__image" data-animate="fade-left">
                <div class="cta-banner__cup-wrap">
                    <img src="{{ asset('images/coffee-cup.png') }}"
                         alt="Bean Scene coffee cup"
                         onerror="this.style.display='none'" />
                    <div class="cta-banner__cup-fallback">
                        <svg viewBox="0 0 240 320" xmlns="http://www.w3.org/2000/svg">
                            {{-- Cup body --}}
                            <path d="M50 80 L60 280 L180 280 L190 80 Z" fill="#fff" stroke="#e0d0b8" stroke-width="2"/>
                            <path d="M55 80 L65 270 L175 270 L185 80 Z" fill="#faf7f2"/>
                            {{-- Brand label --}}
                            <rect x="75" y="130" width="90" height="110" rx="8" fill="#c48b38" opacity="0.15"/>
                            <text x="120" y="175" text-anchor="middle" font-family="serif" font-size="11" fill="#8b5a2b" font-weight="bold">BEAN</text>
                            <text x="120" y="192" text-anchor="middle" font-family="serif" font-size="9" fill="#8b5a2b">SCENE</text>
                            <text x="120" y="207" text-anchor="middle" font-family="serif" font-size="7" fill="#c48b38">MADISON</text>
                            <path d="M85 218 Q120 225 155 218" stroke="#c48b38" stroke-width="1" fill="none"/>
                            {{-- Coffee inside --}}
                            <path d="M55 80 Q120 100 185 80 L180 80 Q120 95 60 80 Z" fill="#6b3a1f" opacity="0.6"/>
                            {{-- Steam --}}
                            <path d="M100 60 Q105 40 98 25" stroke="rgba(255,255,255,0.4)" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <path d="M120 55 Q128 35 120 18" stroke="rgba(255,255,255,0.3)" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M140 60 Q148 38 142 22" stroke="rgba(255,255,255,0.35)" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            {{-- Cup bottom --}}
                            <ellipse cx="120" cy="280" rx="60" ry="8" fill="#e0d0b8"/>
                            {{-- Sleeve --}}
                            <path d="M62 150 L70 240 L170 240 L178 150 Z" fill="#8b5a2b" opacity="0.12"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== TESTIMONIALS ===================== --}}
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-header" data-animate="fade-up">
                <span class="section-eyebrow">Customer Love</span>
                <h2 class="section-title">Our Coffee Perfection <em>Feedback</em></h2>
            </div>

            <div class="testimonials__slider" data-animate="fade-up" data-delay="200">
                @foreach ($testimonials as $testimonial)
                    <div class="testimonial-card">
                        <div class="testimonial-card__quote-icon">
                            <svg viewBox="0 0 40 30" fill="currentColor">
                                <path d="M0 30V18.75Q0 12.5 3.75 7.5T15 0l2.5 3.75Q11.25 5 8.125 9.375T5 18.75V20h7.5V30H0zm22.5 0V18.75Q22.5 12.5 26.25 7.5T37.5 0L40 3.75Q33.75 5 30.625 9.375T27.5 18.75V20H35V30H22.5z"/>
                            </svg>
                        </div>
                        <p class="testimonial-card__text">{{ $testimonial['quote'] }}</p>
                        <div class="testimonial-card__stars">
                            @for ($i = 0; $i < $testimonial['rating']; $i++)
                                <span class="testimonial-card__star">★</span>
                            @endfor
                        </div>
                        <div class="testimonial-card__author">
                            <div class="testimonial-card__avatar">
                                <img src="{{ asset('images/testimonial-thomas.jpg') }}"
                                     alt="{{ $testimonial['name'] }}"
                                     onerror="this.style.display='none'" />
                                <div class="testimonial-card__avatar-fallback">
                                    <svg viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="30" cy="30" r="30" fill="#c48b38" opacity="0.2"/>
                                        <circle cx="30" cy="22" r="10" fill="#c48b38" opacity="0.6"/>
                                        <path d="M10 52 Q15 38 30 38 Q45 38 50 52" fill="#c48b38" opacity="0.4"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="testimonial-card__info">
                                <span class="testimonial-card__name">{{ $testimonial['name'] }}</span>
                                <span class="testimonial-card__role">{{ $testimonial['role'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== SUBSCRIBE ===================== --}}
    <section class="subscribe" id="subscribe">
        <div class="subscribe__bg-overlay"></div>
        <div class="container subscribe__inner" data-animate="fade-up">
            <div class="subscribe__text">
                <span class="section-eyebrow section-eyebrow--light">Stay Connected</span>
                <h2 class="subscribe__title">Subscribe to Get<br>the Latest News</h2>
                <p class="subscribe__desc">
                    Be the first to know about new blends, seasonal specials, exclusive events,
                    and member-only offers. Join the Bean Scene community today.
                </p>
            </div>

            <div class="subscribe__form-wrap">
                @if(session('subscribed'))
                    <div class="subscribe__success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <p>Thank you for subscribing! Welcome to the Bean Scene family.</p>
                    </div>
                @else
                    <form action="{{ route('subscribe') }}" method="POST" class="subscribe__form" novalidate>
                        @csrf
                        <div class="subscribe__input-group">
                            <input
                                type="email"
                                name="email"
                                placeholder="Enter your email address"
                                class="subscribe__input @error('email') subscribe__input--error @enderror"
                                value="{{ old('email') }}"
                                required
                            />
                            <button type="submit" class="btn btn--gold subscribe__btn">Subscribe</button>
                        </div>
                        @error('email')
                            <p class="subscribe__error">{{ $message }}</p>
                        @enderror
                    </form>
                @endif
            </div>
        </div>
    </section>

@endsection
