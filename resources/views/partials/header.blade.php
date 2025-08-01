<header class="header" data-header>
    <div class="container">
        <div class="header-wrapper">
            <a href="{{ route('home') }}" class="logo">
            </a>

            <div class="nav-container">
                <nav class="navbar" data-navbar>
                    <ul class="navbar-list">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="navbar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                                <span>Home</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('about') }}" class="navbar-link {{ request()->routeIs('about') ? 'active' : '' }}">
                                <span>About Us</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('menu') }}" class="navbar-link {{ request()->routeIs('menu') ? 'active' : '' }}">
                                <span>Our Menu</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('blog') }}" class="navbar-link {{ request()->routeIs('blog') ? 'active' : '' }}">
                                <span>Blog</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('contact') }}" class="navbar-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                                <span>Contact Us</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="header-actions">
                   
                    <a href="{{ route('contact') }}" class="btn btn-secondary btn-sm">
                        <span>Reservation</span>
                    </a>
                </div>
            </div>

            <button class="nav-toggle-btn" aria-label="Toggle Menu" data-menu-toggle-btn>
                <span class="line top"></span>
                <span class="line middle"></span>
                <span class="line bottom"></span>
            </button>
        </div>
    </div>
</header>

<!-- Search Overlay -->
<div class="search-container">
    <div class="search-wrapper">
        <form action="{{ route('menu') }}" class="search-form">
            <input type="search" name="search" placeholder="Search our menu..." class="search-input">
            <button type="submit" class="search-submit" aria-label="Search">
                <ion-icon name="search-outline"></ion-icon>
            </button>
        </form>
        <button class="search-close-btn" aria-label="Close search">
            <ion-icon name="close-outline"></ion-icon>
        </button>
    </div>
</div>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" aria-label="Back to top">
    <ion-icon name="arrow-up"></ion-icon>
</a>
