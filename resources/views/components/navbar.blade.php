<nav class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a href="{{ route('home') }}" class="navbar__logo">
            <span class="navbar__logo-icon">☕</span>
            <span class="navbar__logo-text">Bean<strong>Scene</strong></span>
        </a>

        <ul class="navbar__links">
            <li><a href="{{ route('home') }}#discover" class="navbar__link">About</a></li>
            <li><a href="{{ route('home') }}#blends" class="navbar__link">Menu</a></li>
            <li><a href="{{ route('home') }}#features" class="navbar__link">Why Us</a></li>
            <li><a href="{{ route('home') }}#testimonials" class="navbar__link">Reviews</a></li>
            <li><a href="{{ route('home') }}#subscribe" class="navbar__link">Contact</a></li>
        </ul>

        <div class="navbar__actions" style="display: flex; align-items: center; gap: 15px;">
            @auth
                <a href="{{ route('admin.products') }}" class="btn btn--gold navbar__cta" style="padding: 10px 20px; font-size: 0.85rem;">
                    Dashboard
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn--outline-white" style="padding: 9px 20px; font-size: 0.85rem; background: transparent; cursor: pointer; border: 2px solid var(--gold); color: var(--gold); border-radius: 50px; font-weight: 700; transition: all 0.3s;" onmouseover="this.style.backgroundColor='var(--gold)'; this.style.color='white'" onmouseout="this.style.backgroundColor='transparent'; this.style.color='var(--gold)'">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('home') }}#blends" class="btn btn--gold navbar__cta">Order Now</a>
                <a href="{{ route('login') }}" class="navbar__link" style="font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                    Login
                </a>
            @endguest
        </div>

        <button class="navbar__burger" id="navBurger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>
    </div>

    {{-- Mobile Menu (Responsive untuk Layar HP) --}}
    <div class="navbar__mobile" id="navMobile">
        <ul class="navbar__mobile-links">
            <li><a href="{{ route('home') }}#discover">About</a></li>
            <li><a href="{{ route('home') }}#blends">Menu</a></li>
            <li><a href="{{ route('home') }}#features">Why Us</a></li>
            <li><a href="{{ route('home') }}#testimonials">Reviews</a></li>
            <li><a href="{{ route('home') }}#subscribe">Contact</a></li>
            
            @auth
                <li style="border-top: 1px solid rgba(196, 139, 56, 0.2); margin-top: 10px; padding-top: 10px;">
                    <a href="{{ route('admin.products') }}" style="color: var(--gold); font-weight: 700;">Dashboard Admin</a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" style="padding: 10px 0;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: #c5221f; font-weight: bold; cursor: pointer; text-transform: uppercase; font-family: var(--font-sans); font-size: 1rem; letter-spacing: 1px;">
                            Logout
                        </button>
                    </form>
                </li>
            @endauth
            
            @guest
                <li style="border-top: 1px solid rgba(196, 139, 56, 0.2); margin-top: 10px; padding-top: 10px;">
                    <a href="{{ route('login') }}" style="color: var(--gold); font-weight: 700;">Login Admin</a>
                </li>
            @endguest
        </ul>
    </div>
</nav>