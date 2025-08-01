@extends('app')

@section('content')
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
        </div>

        <form action="" class="contact-form">
            <div class="input-wrapper">
                <input type="text" name="name" placeholder="Your Name" required class="input-field">
                <input type="email" name="email" placeholder="Email Address" required class="input-field">
            </div>

            <div class="input-wrapper">
                <input type="tel" name="phone" placeholder="Phone" class="input-field">
                <input type="text" name="subject" placeholder="Subject" class="input-field">
            </div>

            <textarea name="message" placeholder="Your Message" required class="input-field"></textarea>

            <button type="submit" class="btn btn-primary">
                <span>Send Message</span>
                <ion-icon name="arrow-forward" class="btn-icon"></ion-icon>
            </button>
        </form>
    </div>
</section>
@endsection
