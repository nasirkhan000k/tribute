<link rel="stylesheet" href="{{ asset('css/header.css') }}">

<header class="navbar">

    <!-- Logo -->
    <div class="logo">
        <span class="logo-icon">
            <img src="{{ asset('images/gov_logo.webp') }}" alt="">
            <img src="{{ asset('images/logo-new.webp') }}" alt="">
            <img src="{{ asset('images/logo_2.webp') }}" alt="">
        </span>

        <div class="logo-text">
            <h2>झारखंड</h2>
            <p>आदिवासी महोत्सव 2026</p>
        </div>
    </div>

    <!-- Desktop Menu -->
    <nav class="nav-menu">
        <a href="{{ route('home') }}">श्रद्धांजलि अर्पित करें</a>
        <a href="{{ route('biography') }}">जीवन परिचय</a>
        <a href="{{ route('message') }}">मुख्यमंत्री का संदेश</a>
        <a href="{{ route('about') }}">हमारे बारे में</a>
        <a href="{{ route('gallery') }}">गैलरी</a>
        <a href="{{ route('contact') }}">कार्यक्रम स्थल</a>
    </nav>

    <!-- Mobile Hamburger -->
    <div class="menu-btn" onclick="openMenu()">
        &#9776;
    </div>

</header>

<!-- Sidebar -->
<div id="mobileMenu" class="mobile-menu">

    <div class="menu-header">

        <div class="logo">
            <span class="logo-icon">
                <img src="{{ asset('images/gov_logo.webp') }}" alt="">
                <img src="{{ asset('images/logo-new.webp') }}" alt="">
                <img src="{{ asset('images/logo_2.webp') }}" alt="">
            </span>

            {{-- <div class="logo-text">
                <h2>झारखंड</h2>
                <p>आदिवासी महोत्सव 2026</p>
            </div> --}}
        </div>

        <span class="close-btn" onclick="closeMenu()">&times;</span>

    </div>

    <a href="{{ route('home') }}">श्रद्धांजलि अर्पित करें</a>
    <a href="{{ route('biography') }}">जीवन परिचय</a>
    <a href="{{ route('message') }}">मुख्यमंत्री का संदेश</a>
    <a href="{{ route('about') }}">हमारे बारे में</a>
    <a href="{{ route('gallery') }}">गैलरी</a>
    <a href="{{ route('contact') }}">कार्यक्रम स्थल</a>

</div>
