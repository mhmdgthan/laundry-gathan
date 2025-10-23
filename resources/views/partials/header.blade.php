<header>
    <!-- Header Start -->
    <div class="header-area">
        <div class="main-header header-sticky">
            <!-- Logo -->
            <div class="header-left">
                <div class="logo">
                    <a href="/">
                        <img src="{{ asset('assets/img/logo/' .$company->logo) }}" alt="{{ $company->name }}">
                    </a>
                </div>
                <div class="menu-wrapper d-flex align-items-center">
                    <!-- Main-menu -->
                    <div class="main-menu d-none d-lg-block">
                        <nav> 
                          <ul id="navigation">
                                <li class="{{ request()->is('/') ? 'active' : '' }}">
                                    <a href="/">Home</a>
                                </li>
                                <li class="{{ request()->is('about') ? 'active' : '' }}">
                                    <a href="/about">About</a>
                                </li>
                                <li class="{{ request()->is('services') ? 'active' : '' }}">
                                    <a href="/services">Services</a>
                                </li>
                                <li class="{{ request()->is('blog*') ? 'active' : '' }}">
                                    <a href="/blog">Blog</a>
                                </li>
                                <li class="{{ request()->is('contact') ? 'active' : '' }}">
                                    <a href="/contact">Contact</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div> 
            <div class="header-right d-none d-lg-block">
                <a href="tel:{{ $company->phone }}" class="header-btn1">
                    <img src="{{ asset('assets/img/icon/call.png') }}" alt="Call">
                    {{ $company->phone }}
                </a>
                <a href="mailto:{{ $company->email }}" class="header-btn2">
                  Buat Janji Temu
                </a>
            </div>
            <!-- Mobile Menu -->
            <div class="col-12">
                <div class="mobile_menu d-block d-lg-none"></div>
            </div>
        </div>
    </div>
    <!-- Header End -->
</header>
