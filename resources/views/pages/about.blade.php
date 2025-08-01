@extends('app')

@section('content')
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
                SYED's Burgers, and Best Pizzas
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
                    <ion-icon name="checkmark-circle"></ion-icon>
                    <span class="span">Fresh & Organic Ingredients</span>
                </li>
                <li class="about-item">
                    <ion-icon name="checkmark-circle"></ion-icon>
                    <span class="span">Expert Chefs</span>
                </li>
                <li class="about-item">
                    <ion-icon name="checkmark-circle"></ion-icon>
                    <span class="span">Best Quality Food</span>
                </li>
                <li class="about-item">
                    <ion-icon name="checkmark-circle"></ion-icon>
                    <span class="span">Fast & Free Delivery</span>
                </li>
            </ul>
            <a href="{{ route('menu') }}" class="btn btn-primary">View Our Menu</a>
        </div>
    </div>
</section>
@endsection
