<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SYED's Food @yield('title')</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
        <link rel="icon" href="{{ asset('images/ammar.jpg') }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ asset('images/ammar.jpg') }}" type="image/x-icon">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- Vue 3 -->
        <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
        <!-- Our App -->
        // Remove Vite reference since we're using Vue.js directly from CDN
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    </head>
    <body>
        <div id="app">
            @include('partials.header')
        
        <main>
            @yield('content')
        </main>

        @include('partials.footer')
        </div> <!-- Close #app -->
        
        <!-- Back to Top Button -->
        <button class="back-to-top">
            <ion-icon name="arrow-up-outline"></ion-icon>
        </button>
        
        <script src="{{ asset('js/script.js') }}"></script>
        <script>
            // Back to Top Button
            const backToTopButton = document.querySelector('.back-to-top');
            
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('active');
                } else {
                    backToTopButton.classList.remove('active');
                }
            });
            
            backToTopButton.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
            
            // Add animation class to elements when they come into view
            const animateOnScroll = () => {
                const elements = document.querySelectorAll('.card, .section-title, .hero-content');
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const screenPosition = window.innerHeight / 1.3;
                    
                    if (elementPosition < screenPosition) {
                        element.classList.add('animate');
                    }
                });
            };
            
            window.addEventListener('scroll', animateOnScroll);
            window.addEventListener('load', animateOnScroll);
        </script>
    </body>
</html>
