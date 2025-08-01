@extends('app')

@section('content')
<!-- HERO SECTION -->
<section class="hero" id="home" style="background-image: url('{{ asset('images/ss.jpeg') }}');">
    <div class="container">
        <div class="hero-content">
            <p class="hero-subtitle">Welcome to</p>
            <h1 class="h1 hero-title">SYED's Food</h1>
            <p class="hero-text">Discover the most delicious food and drinks in town, made with love and the finest ingredients.</p>
            <div class="hero-buttons">
                <a href="{{ route('menu') }}" class="btn btn-secondary">View Menu</a>
                <a href="{{ route('contact') }}" class="btn btn-secondary">Order Now</a>
            </div>
        </div>
        <figure class="hero-banner">
            <img src="{{ asset('images/hero-banner-bg.png') }}" height="50%" width="50%" class="w-100 hero-img-bg">
            <img src="{{ asset('images/hero-banner.png') }}" height="50%" width="50%" loading="lazy" alt="Burger" class="w-100 hero-img">
        </figure>
    </div>
</section>

<!-- FEATURED SECTIONS -->
<section class="section featured-sections">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">Explore Our</p>
            <h2 class="h2 section-title">What We Offer</h2>
        </div>

        <div class="featured-grid">
            <a href="{{ route('about') }}" class="featured-card">
                <div class="card-icon">
                    <ion-icon name="restaurant"></ion-icon>
                </div>
                <h3 class="h4 card-title">Our Story</h3>
                <p class="card-text">Learn about our passion for food and commitment to quality ingredients.</p>
                <span class="card-link">Read More <ion-icon name="arrow-forward"></ion-icon></span>
            </a>

            <a href="{{ route('menu') }}" class="featured-card">
                <div class="card-icon">
                    <ion-icon name="fast-food"></ion-icon>
                </div>
                <h3 class="h4 card-title">Our Menu</h3>
                <p class="card-text">Explore our delicious selection of burgers, pizzas, and more.</p>
                <span class="card-link">View Menu <ion-icon name="arrow-forward"></ion-icon></span>
            </a>

            <a href="{{ route('blog') }}" class="featured-card">
                <div class="card-icon">
                    <ion-icon name="newspaper"></ion-icon>
                </div>
                <h3 class="h4 card-title">Latest News</h3>
                <p class="card-text">Stay updated with our latest recipes, offers, and food trends.</p>
                <span class="card-link">Read Blog <ion-icon name="arrow-forward"></ion-icon></span>
            </a>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="section section-divider gray about" id="about">
    <div class="container">
        <div class="about-banner">
            <img src="{{ asset('images/hero-banner.png') }}" loading="lazy" alt="Delicious Food" class="w-100 about-img">
            <div class="sale-badge">
                <span class="sale-text">Special Offer</span>
                <span class="sale-percent">50% OFF</span>
            </div>
        </div>
        <div class="about-content">
            <h2 class="h2 section-title">
                SYED's  Burgers, and Best Pizzas
                <span class="span">in Town!</span>
            </h2>
            <p class="section-text">
            The restaurants in Pattoki, especially around Quaid-e-Azam Chowk, cater to a diverse
             crowd, including many families from nearby towns and rural areas who have moved closer 
             to the city in recent years. It is also known that many of these eateries are run by
              local families, preserving traditional flavors and a strong sense of community.
            </p>
            <ul class="about-list">
                <li class="about-item">
                    <ion-icon name="checkmark-outline"></ion-icon>
                    <span class="span">Delicious & Healthy Foods</span>
                </li>
                <!-- OTHER LIST ITEMS -->
            </ul>
            <button class="btn btn-secondary">Order Now</button>
        </div>
    </div>
</section>

<!-- FOOD MENU SECTION -->
<section class="section food-menu" id="food-menu">
    <div class="container">
        <p class="section-subtitle">Popular Dishes</p>
        <h2 class="h2 section-title">
            Our Delicious <span class="span">Foods</span>
        </h2>
        <p class="section-text">
            Discover our delicious menu items made with the freshest ingredients and prepared with love.
        </p>
        
        <div class="food-menu-category">
            <button class="category-btn active" data-category="all">All</button>
            <button class="category-btn" data-category="burger">Burgers</button>
            <button class="category-btn" data-category="pizza">Pizzas</button>
            <button class="category-btn" data-category="sides">Sides</button>
            <button class="category-btn" data-category="drinks">Drinks</button>
        </div>

        <div class="food-menu-grid">
            <!-- Menu Item 1 -->
            <div class="food-menu-card" data-category="burger">
                <div class="card-banner">
                    <img src="{{ asset('images/b 1.jpeg') }}" alt="Classic Burger" loading="lazy" class="w-100">
                    <div class="badge">-15%</div>
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Classic Burger</h3>
                    <p class="card-text">Juicy beef patty with fresh vegetables, cheese, and our special sauce</p>
                    <div class="price-wrapper">
                        <p class="price">$12.99</p>
                        <del class="del">$15.99</del>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Menu Item 2 -->
            <div class="food-menu-card" data-category="pizza">
                <div class="card-banner">
                    <img src="{{ asset('images/p1.jpg') }}" alt="Pepperoni Pizza" loading="lazy" class="w-100">
                    <div class="badge">-10%</div>
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Pepperoni Pizza</h3>
                    <p class="card-text">Classic pepperoni with mozzarella, tomato sauce, and fresh basil</p>
                    <div class="price-wrapper">
                        <p class="price">$14.99</p>
                        <del class="del">$16.99</del>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Menu Item 3 -->
            <div class="food-menu-card" data-category="sides">
                <div class="card-banner">
                    <img src="{{ asset('images/ff.jpg') }}" alt="French Fries" loading="lazy" class="w-100">
                </div>
                <div class="wrapper">
                    <h3 class="card-title">French Fries</h3>
                    <p class="card-text">Crispy golden fries seasoned with sea salt, served with ketchup or mayonnaise</p>
                    <div class="price-wrapper">
                        <p class="price">$4.99</p>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

           
            <!-- Menu Item 5 - Refreshing Soda -->
            <div class="food-menu-card" data-category="drinks">
                <div class="card-banner">
                    <img src="{{ asset('images/d1.jpeg') }}" alt="Refreshing Soda" loading="lazy" class="w-100">
                    <div class="badge">Popular</div>
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Refreshing Soda</h3>
                    <p class="card-text">Chilled soda with ice, perfect with any meal</p>
                    <div class="price-wrapper">
                        <p class="price">$2.99</p>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Menu Item 6 - Dessert Special -->
            <div class="food-menu-card" data-category="desserts">
                <div class="card-banner">
                    <img src="{{ asset('images/br 1.jpeg') }}" alt="Dessert Special" loading="lazy" class="w-100">
                    <div class="badge">-10%</div>
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Dessert Special</h3>
                    <p class="card-text">Delicious dessert selection with chocolate sauce and fresh fruits</p>
                    <div class="price-wrapper">
                        <p class="price">$6.99</p>
                        <del class="del">$7.99</del>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Menu Item 7 - Cheeseburger -->
            <div class="food-menu-card" data-category="burger">
                <div class="card-banner">
                    <img src="{{ asset('images/b2.jpeg') }}" alt="Cheese Burger" loading="lazy" class="w-100">
                    <div class="badge">-20%</div>
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Cheeseburger</h3>
                    <p class="card-text">Classic cheeseburger with cheddar, lettuce, tomato, pickles, and special sauce</p>
                    <div class="price-wrapper">
                        <p class="price">$10.99</p>
                        <del class="del">$13.99</del>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BLOG SECTION -->
<section class="section blog" id="blog">
    <div class="container">
        <p class="section-subtitle">Latest News</p>
        <h2 class="h2 section-title">
            Our Food <span class="span">Blog</span>
        </h2>
        <p class="section-text">
            Stay updated with the latest food trends, recipes, and news from our kitchen.
        </p>
        <div class="blog-list">
            <!-- Blog Post 1 -->
            <div class="blog-card">
                <div class="blog-banner">
                    <img src="{{ asset('images/r1.jpg') }}" alt="Delicious Burger Recipe" loading="lazy">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <div class="blog-meta-item">
                            <ion-icon name="calendar-outline"></ion-icon>
                            <time datetime="2025-07-01">July 1, 2025</time>
                        </div>
                        <div class="blog-meta-item">
                            <ion-icon name="person-outline"></ion-icon>
                            <span>Admin</span>
                        </div>
                    </div>
                    <h3 class="blog-title">The Perfect Burger: Tips from Our Master Chef</h3>
                    <p class="blog-text">Learn the secrets behind crafting the juiciest, most flavorful burgers that will impress your family and friends at your next BBQ.</p>
                    <a href="#" class="blog-btn">Read More <ion-icon name="arrow-forward"></ion-icon></a>
                </div>
            </div>

            <!-- Blog Post 2 -->
            <div class="blog-card">
                <div class="blog-banner">
                    <img src="{{ asset('images/r2.jpg') }}" alt="Pizza Making Class" loading="lazy">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <div class="blog-meta-item">
                            <ion-icon name="calendar-outline"></ion-icon>
                            <time datetime="2025-06-20">June 20, 2025</time>
                        </div>
                        <div class="blog-meta-item">
                            <ion-icon name="person-outline"></ion-icon>
                            <span>Chef Maria</span>
                        </div>
                    </div>
                    <h3 class="blog-title">Artisan Pizza: From Dough to Delicious</h3>
                    <p class="blog-text">Discover the art of making authentic Italian pizza at home with our step-by-step guide and professional tips.</p>
                    <a href="#" class="blog-btn">Read More <ion-icon name="arrow-forward"></ion-icon></a>
                </div>
            </div>

            <!-- Blog Post 3 -->
            <div class="blog-card">
                <div class="blog-banner">
                    <img src="{{ asset('images/r3.jpg') }}" alt="Healthy Eating" loading="lazy">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <div class="blog-meta-item">
                            <ion-icon name="calendar-outline"></ion-icon>
                            <time datetime="2025-06-10">June 10, 2025</time>
                        </div>
                        <div class="blog-meta-item">
                            <ion-icon name="person-outline"></ion-icon>
                            <span>Nutritionist</span>
                        </div>
                    </div>
                    <h3 class="blog-title">Balanced Meals for Busy People</h3>
                    <p class="blog-text">Quick and nutritious meal ideas that fit into your busy schedule without compromising on taste or health benefits.</p>
                    <a href="#" class="blog-btn">Read More <ion-icon name="arrow-forward"></ion-icon></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="section contact" id="contact">
    <div class="container">
        <div class="contact-content">
            <p class="section-subtitle">Contact Us</p>
            <h2 class="h2 section-title">
                Get In <span class="span">Touch</span>
            </h2>
            <p class="section-text">
                Have questions or feedback? We'd love to hear from you. Reach out to us through any of the following methods.
            </p>
            
            <ul class="contact-list">
                <li class="contact-item">
                    <div class="contact-icon">
                        <ion-icon name="location"></ion-icon>
                    </div>
                    <div>
                        <h3 class="h4 contact-item-title">Our Location</h3>
                        <address class="contact-text">
                            Quaid-e-Azam chok street 12, City Pattoki
                        </address>
                    </div>
                </li>

                <li class="contact-item">
                    <div class="contact-icon">
                        <ion-icon name="call"></ion-icon>
                    </div>
                    <div>
                        <h3 class="h4 contact-item-title">Phone Number</h3>
                        <a href="tel:+923214499478" class="contact-link">+92 321 4499478</a>
                    </div>
                </li>

                <li class="contact-item">
                    <div class="contact-icon">
                        <ion-icon name="mail"></ion-icon>
                    </div>
                    <div>
                        <h3 class="h4 contact-item-title">Email Address</h3>
                        <a href="mailto:syedammar496539@gmail.com" class="contact-link">syedammar496539@gmail.com</a>
                    </div>
                </li>
            </ul>

                <form action="#" class="contact-form">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" class="input-field" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" class="input-field" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="subject" placeholder="Subject" class="input-field" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Message" class="input-field" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-hover">
                        <span>Send Message</span>
                        <ion-icon name="paper-plane-outline"></ion-icon>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
