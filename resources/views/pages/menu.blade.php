@extends('app')

@section('content')
<!-- MENU SECTION -->
<section class="section food-menu" id="menu">
    <div class="container">
        <p class="section-subtitle">Our Menu</p>
        <h2 class="h2 section-title">
            Explore Our <span class="span">Delicious</span> Dishes
        </h2>
        <p class="section-text">
            Discover our full menu featuring a wide variety of delicious dishes made with the freshest ingredients.
        </p>
        
        <div class="food-menu-category">
            <button class="category-btn active" data-category="all">All</button>
            <button class="category-btn" data-category="burger">Burgers</button>
            <button class="category-btn" data-category="pizza">Pizzas</button>
            <button class="category-btn" data-category="sides">Sides</button>
            <button class="category-btn" data-category="drinks">Drinks</button>
            <button class="category-btn" data-category="desserts">Desserts</button>
        </div>

        <div class="food-menu-grid">
            <!-- Burgers -->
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

            <div class="food-menu-card" data-category="burger">
                <div class="card-banner">
                    <img src="{{ asset('images/b2.jpeg') }}" alt="Cheese Burger" loading="lazy" class="w-100">
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Cheese Burger</h3>
                    <p class="card-text">Double cheese with special sauce, lettuce, tomato, and pickles</p>
                    <div class="price-wrapper">
                        <p class="price">$14.99</p>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Pizzas -->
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

            <div class="food-menu-card" data-category="pizza">
                <div class="card-banner">
                    <img src="{{ asset('images/p2.jpg') }}" alt="Margherita Pizza" loading="lazy" class="w-100">
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Margherita Pizza</h3>
                    <p class="card-text">Fresh tomatoes, buffalo mozzarella, basil, and extra virgin olive oil</p>
                    <div class="price-wrapper">
                        <p class="price">$12.99</p>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Sides -->
            <div class="food-menu-card" data-category="sides">
                <div class="card-banner">
                    <img src="{{ asset('images/ff.jpg') }}" alt="French Fries" loading="lazy" class="w-100">
                </div>
                <div class="wrapper">
                    <h3 class="card-title">French Fries</h3>
                    <p class="card-text">Golden crispy fries with sea salt, served with ketchup or garlic aioli</p>
                    <div class="price-wrapper">
                        <p class="price">$4.99</p>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <div class="food-menu-card" data-category="sides">
                <div class="card-banner">
                    <img src="{{ asset('images/or.jpg') }}" alt="Onion Rings" loading="lazy" class="w-100">
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Onion Rings</h3>
                    <p class="card-text">Crispy beer-battered onion rings with spicy dipping sauce</p>
                    <div class="price-wrapper">
                        <p class="price">$5.99</p>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Drinks -->
            <div class="food-menu-card" data-category="drinks">
                <div class="card-banner">
                    <img src="{{ asset('images/d1.jpeg') }}" alt="Refreshing Drinks" loading="lazy" class="w-100">
                    <div class="badge">Popular</div>
                </div>
                <div class="wrapper">
                    <h3 class="card-title">Refreshing Drinks</h3>
                    <p class="card-text">Choice of cola, lemon-lime, or orange, served chilled with ice</p>
                    <div class="price-wrapper">
                        <p class="price">$2.99</p>
                    </div>
                    <button class="btn-add-to-cart">
                        <ion-icon name="cart-outline"></ion-icon>
                        Add to Cart
                    </button>
                </div>
            </div>

            <!-- Desserts -->
            <div class="food-menu-card" data-category="desserts">
                <div class="card-banner">
                    <img src="{{ asset('images/br 1.jpeg') }}" alt="Dessert Special" loading="lazy" class="w-100">
                    <div class="badge">-20%</div>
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
        </div>
    </div>
</section>

<!-- Add the JavaScript for category filtering -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryButtons = document.querySelectorAll('.category-btn');
    const menuItems = document.querySelectorAll('.food-menu-card');

    categoryButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons
            categoryButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            button.classList.add('active');
            
            const category = button.getAttribute('data-category');
            
            // Filter menu items
            menuItems.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endsection
