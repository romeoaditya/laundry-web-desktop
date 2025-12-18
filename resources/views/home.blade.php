@extends('layouts.app')
@section('title', 'CleanWave - Laundry Made Easy')
@section('content')

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


<!-- Hero Section -->
<section id="home" class="hero-modern">
  <div class="container">
    <div class="hero-grid">
      <div class="hero-content">
        <div class="hero-badge">
          <i class="fas fa-check-circle"></i>
          <span>Trusted by 2,300+ Customers</span>
        </div>
        <h1 class="hero-title">
          Professional Laundry
          <span class="hero-highlight">Service at Your Door</span>
        </h1>
        <p class="hero-description">
          Fast, clean, and reliable laundry service. From wash & fold to dry cleaning, we handle everything with care and deliver on time.
        </p>
        <div class="hero-actions">
          <button class="btn-hero-primary" onclick="scrollToSection('#contact')">
            <span>Order Now</span>
            <i class="fas fa-arrow-right"></i>
          </button>
          <button class="btn-hero-secondary" onclick="scrollToSection('#services')">
            <i class="fas fa-play-circle"></i>
            <span>View Services</span>
          </button>
        </div>
        <div class="hero-stats">
          <div class="stat-item">
            <h3>2.3k+</h3>
            <p>Happy Clients</p>
          </div>
          <div class="stat-item">
            <h3>24hrs</h3>
            <p>Express Service</p>
          </div>
          <div class="stat-item">
            <h3>100%</h3>
            <p>Satisfaction</p>
          </div>
        </div>
      </div>
      <div class="hero-image">
        <div class="image-wrapper">
          <img src="{{ asset('images/hero.png') }}" alt="Laundry Service">
          <div class="floating-card card-1">
            <i class="fas fa-star"></i>
            <div>
              <strong>4.9/5</strong>
              <span>Rating</span>
            </div>
          </div>
          <div class="floating-card card-2">
            <i class="fas fa-clock"></i>
            <div>
              <strong>Fast</strong>
              <span>Delivery</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Services Section -->
<section id="services" class="services-modern">
  <div class="container">
    <div class="section-header">
      <span class="section-badge">Our Services</span>
      <h2 class="section-title">What We Offer</h2>
      <p class="section-subtitle">Comprehensive laundry solutions tailored to your needs</p>
    </div>
    
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-weight"></i>
        </div>
        <h3>Wash & Fold</h3>
        <p>Professional wash and fold service. Your clothes cleaned, dried, and neatly folded.</p>
        <ul class="service-features">
          <li><i class="fas fa-check"></i> Starting from 3kg</li>
          <li><i class="fas fa-check"></i> 2-3 days delivery</li>
          <li><i class="fas fa-check"></i> Free pickup & delivery</li>
        </ul>
        <div class="service-price">
          <span class="price">Rp 7,000</span>
          <span class="unit">/kg</span>
        </div>
      </div>

      <div class="service-card featured">
        <div class="featured-badge">Most Popular</div>
        <div class="service-icon">
          <i class="fas fa-tshirt"></i>
        </div>
        <h3>Wash & Iron</h3>
        <p>Complete service with washing, drying, and professional ironing for crisp results.</p>
        <ul class="service-features">
          <li><i class="fas fa-check"></i> Premium washing</li>
          <li><i class="fas fa-check"></i> Professional ironing</li>
          <li><i class="fas fa-check"></i> Same quality as new</li>
        </ul>
        <div class="service-price">
          <span class="price">Rp 9,000</span>
          <span class="unit">/kg</span>
        </div>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-bolt"></i>
        </div>
        <h3>Express Service</h3>
        <p>Need it fast? Our express service delivers your laundry within 24 hours.</p>
        <ul class="service-features">
          <li><i class="fas fa-check"></i> 24-hour service</li>
          <li><i class="fas fa-check"></i> Priority handling</li>
          <li><i class="fas fa-check"></i> Quality guaranteed</li>
        </ul>
        <div class="service-price">
          <span class="price">Rp 13,500</span>
          <span class="unit">/kg</span>
        </div>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-spray-can"></i>
        </div>
        <h3>Dry Cleaning</h3>
        <p>Specialized care for delicate fabrics and formal wear with professional dry cleaning.</p>
        <ul class="service-features">
          <li><i class="fas fa-check"></i> Delicate fabric care</li>
          <li><i class="fas fa-check"></i> Stain removal</li>
          <li><i class="fas fa-check"></i> Professional finish</li>
        </ul>
        <div class="service-price">
          <span class="price">Rp 25,000</span>
          <span class="unit">/item</span>
        </div>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-bed"></i>
        </div>
        <h3>Bed Linen</h3>
        <p>Deep cleaning for bed covers, curtains, blankets, and other large items.</p>
        <ul class="service-features">
          <li><i class="fas fa-check"></i> Large items accepted</li>
          <li><i class="fas fa-check"></i> Deep cleaning</li>
          <li><i class="fas fa-check"></i> Fresh & hygienic</li>
        </ul>
        <div class="service-price">
          <span class="price">Rp 35,000</span>
          <span class="unit">/piece</span>
        </div>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-shoe-prints"></i>
        </div>
        <h3>Shoes & Bags</h3>
        <p>Specialized cleaning for your favorite shoes and bags to keep them looking new.</p>
        <ul class="service-features">
          <li><i class="fas fa-check"></i> All materials</li>
          <li><i class="fas fa-check"></i> Deep cleaning</li>
          <li><i class="fas fa-check"></i> Odor removal</li>
        </ul>
        <div class="service-price">
          <span class="price">Rp 40,000</span>
          <span class="unit">/pair</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How It Works -->
<section id="steps" class="how-it-works">
  <div class="container">
    <div class="section-header">
      <span class="section-badge">Simple Process</span>
      <h2 class="section-title">How It Works</h2>
      <p class="section-subtitle">Four easy steps to fresh, clean laundry</p>
    </div>

    <div class="steps-container">
      <div class="step-item">
        <div class="step-number">01</div>
        <div class="step-icon">
          <i class="fas fa-mobile-alt"></i>
        </div>
        <h3>Place Order</h3>
        <p>Choose your service and schedule pickup through our website or phone.</p>
      </div>

      <div class="step-connector"></div>

      <div class="step-item">
        <div class="step-number">02</div>
        <div class="step-icon">
          <i class="fas fa-truck-pickup"></i>
        </div>
        <h3>We Pickup</h3>
        <p>Our driver arrives at your location to collect your laundry items.</p>
      </div>

      <div class="step-connector"></div>

      <div class="step-item">
        <div class="step-number">03</div>
        <div class="step-icon">
          <i class="fas fa-hands-wash"></i>
        </div>
        <h3>We Clean</h3>
        <p>Your items are professionally cleaned, dried, and prepared with care.</p>
      </div>

      <div class="step-connector"></div>

      <div class="step-item">
        <div class="step-number">04</div>
        <div class="step-icon">
          <i class="fas fa-home"></i>
        </div>
        <h3>We Deliver</h3>
        <p>Clean laundry delivered back to you, fresh and ready to wear.</p>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose">
  <div class="container">
    <div class="why-choose-grid">
      <div class="why-choose-content">
        <span class="section-badge">Why Choose Us</span>
        <h2 class="section-title">The CleanWave Difference</h2>
        <p class="why-choose-description">
          We're not just another laundry service. We're your trusted partner in keeping your clothes fresh, clean, and looking their best.
        </p>
        
        <div class="features-list">
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <div class="feature-content">
              <h4>Quality Guaranteed</h4>
              <p>We use premium detergents and advanced equipment for the best results.</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div class="feature-content">
              <h4>On-Time Delivery</h4>
              <p>We respect your time and always deliver as promised.</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-leaf"></i>
            </div>
            <div class="feature-content">
              <h4>Eco-Friendly</h4>
              <p>Environmentally safe products that are gentle on fabrics.</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-headset"></i>
            </div>
            <div class="feature-content">
              <h4>24/7 Support</h4>
              <p>Our customer service team is always ready to help you.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="why-choose-image">
        <div class="stats-card">
          <div class="stats-row">
            <div class="stat-box">
              <h3>2,300+</h3>
              <p>Happy Customers</p>
            </div>
            <div class="stat-box">
              <h3>50k+</h3>
              <p>Orders Completed</p>
            </div>
          </div>
          <div class="stats-row">
            <div class="stat-box">
              <h3>5 Years</h3>
              <p>Experience</p>
            </div>
            <div class="stat-box">
              <h3>98%</h3>
              <p>Satisfaction Rate</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section id="testimonials" class="testimonials-modern">
  <div class="container">
    <div class="section-header">
      <span class="section-badge">Testimonials</span>
      <h2 class="section-title">What Our Clients Say</h2>
      <p class="section-subtitle">Real feedback from real customers</p>
    </div>

    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="testimonial-avatar">
            <i class="fas fa-user"></i>
          </div>
          <div class="testimonial-info">
            <h4>Satria Irawan</h4>
            <div class="testimonial-rating">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="testimonial-text">
          "Fast service, clothes smell amazing, and everything is perfectly ironed. Been using CleanWave for 6 months and never disappointed."
        </p>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="testimonial-avatar">
            <i class="fas fa-user"></i>
          </div>
          <div class="testimonial-info">
            <h4>Romeo Pratama</h4>
            <div class="testimonial-rating">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="testimonial-text">
          "Really satisfied! Free pickup and delivery saves me so much time. The staff is friendly and professional."
        </p>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="testimonial-avatar">
            <i class="fas fa-user"></i>
          </div>
          <div class="testimonial-info">
            <h4>Yandi Nugraha</h4>
            <div class="testimonial-rating">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="testimonial-text">
          "Affordable prices with excellent quality. The express service is a lifesaver when I need clean clothes urgently."
        </p>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="testimonial-avatar">
            <i class="fas fa-user"></i>
          </div>
          <div class="testimonial-info">
            <h4>Ristrian Saputra</h4>
            <div class="testimonial-rating">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="testimonial-text">
          "Friendly staff and the results are always satisfying. My white shirts come back looking brand new every time."
        </p>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="testimonial-avatar">
            <i class="fas fa-user"></i>
          </div>
          <div class="testimonial-info">
            <h4>Diana Putri</h4>
            <div class="testimonial-rating">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="testimonial-text">
          "The dry cleaning service is top-notch. My formal dresses are handled with such care. Highly recommended!"
        </p>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="testimonial-avatar">
            <i class="fas fa-user"></i>
          </div>
          <div class="testimonial-info">
            <h4>Andi Kusuma</h4>
            <div class="testimonial-rating">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <p class="testimonial-text">
          "Been a loyal customer for 2 years. Consistent quality and on-time delivery. They even cleaned my wedding suit perfectly!"
        </p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section id="faq" class="faq-modern">
  <div class="container">
    <div class="section-header">
      <span class="section-badge">FAQ</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
      <p class="section-subtitle">Everything you need to know about our services</p>
    </div>

    <div class="faq-grid">
      <div class="faq-item" data-faq="0">
        <div class="faq-question">
          <span>Is pickup and delivery really free?</span>
          <div class="faq-icon">
            <i class="fas fa-plus"></i>
          </div>
        </div>
        <div class="faq-answer">
          <p>Yes! We provide free pickup and delivery for orders within the city with a minimum of 3kg. For areas outside the city, additional charges may apply based on distance.</p>
        </div>
      </div>

      <div class="faq-item" data-faq="1">
        <div class="faq-question">
          <span>How long does it take to complete my laundry?</span>
          <div class="faq-icon">
            <i class="fas fa-plus"></i>
          </div>
        </div>
        <div class="faq-answer">
          <p>Standard service takes 2-3 business days. For express service, we can complete your order within 24 hours with an additional 50% charge. Items must be dropped off before 9 AM for same-day express service.</p>
        </div>
      </div>

      <div class="faq-item" data-faq="2">
        <div class="faq-question">
          <span>Do you offer same-day express service?</span>
          <div class="faq-icon">
            <i class="fas fa-plus"></i>
          </div>
        </div>
        <div class="faq-answer">
          <p>Absolutely! Our 24-hour express service is available with a 50% surcharge. Just make sure your laundry is picked up or dropped off before 9 AM to be completed the same day.</p>
        </div>
      </div>

      <div class="faq-item" data-faq="3">
        <div class="faq-question">
          <span>Can you clean bed covers and curtains?</span>
          <div class="faq-icon">
            <i class="fas fa-plus"></i>
          </div>
        </div>
        <div class="faq-answer">
          <p>Yes! We handle bed covers, curtains, blankets, and bed sheets. Large items like these are charged per piece with special rates.</p>
        </div>
      </div>

      <div class="faq-item" data-faq="4">
        <div class="faq-question">
          <span>Is ironing included in all services?</span>
          <div class="faq-icon">
            <i class="fas fa-plus"></i>
          </div>
        </div>
        <div class="faq-answer">
          <p>Yes, our standard laundry packages include professional ironing for all clothing items. We iron everything neatly and fold according to standards. We also offer a wash-only option at a lower price if you prefer.</p>
        </div>
      </div>

      <div class="faq-item" data-faq="5">
        <div class="faq-question">
          <span>What payment methods do you accept?</span>
          <div class="faq-icon">
            <i class="fas fa-plus"></i>
          </div>
        </div>
        <div class="faq-answer">
          <p>We accept cash, bank transfer, e-wallets (OVO, DANA, GoPay), and QRIS. Payment can be made upon delivery or in advance when placing your order.</p>
        </div>
      </div>

      <div class="faq-item" data-faq="6">
        <div class="faq-question">
          <span>What if my clothes get damaged?</span>
          <div class="faq-icon">
            <i class="fas fa-plus"></i>
          </div>
        </div>
        <div class="faq-answer">
          <p>We handle all items with utmost care. In the rare event of damage, we have an insurance policy that covers up to 10x the cleaning cost. Simply report any issues within 24 hours of delivery.</p>
        </div>
      </div>

      <div class="faq-item" data-faq="7">
        <div class="faq-question">
          <span>Do you offer subscription or membership packages?</span>
          <div class="faq-icon">
            <i class="fas fa-plus"></i>
          </div>
        </div>
        <div class="faq-answer">
          <p>Yes! We offer monthly subscription packages with discounted rates for regular customers. Contact us for more details about our membership benefits and pricing.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact -->
<section id="contact" class="contact-modern">
  <div class="container">
    <div class="contact-wrapper">
      <div class="contact-info-section">
        <span class="section-badge">Get In Touch</span>
        <h2 class="section-title">Contact Us</h2>
        <p class="contact-description">
          Have questions or ready to schedule a pickup? We're here to help you with the best laundry service experience.
        </p>

        <div class="contact-info-list">
          <div class="contact-info-item">
            <div class="contact-info-icon">
              <i class="fas fa-phone-alt"></i>
            </div>
            <div class="contact-info-content">
              <h4>Phone</h4>
              <a href="tel:+6289517773205">+62 895-1777-3205</a>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="contact-info-content">
              <h4>Email</h4>
              <a href="mailto:info@cleanwave.com">info@cleanwave.com</a>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="contact-info-content">
              <h4>Address</h4>
              <p>Jl. Raya Parung - Ciputat No.88, Sawangan, Kota Depok</p>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div class="contact-info-content">
              <h4>Business Hours</h4>
              <p>Monday - Sunday: 08:00 - 20:00 WIB</p>
            </div>
          </div>
        </div>

        <div class="social-links">
          <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

      <div class="contact-form-section">
        <div class="success-message" id="successMessage">
          <i class="fas fa-check-circle"></i>
          <p>Message sent successfully! We'll get back to you soon.</p>
        </div>

        <form id="contactForm" class="contact-form-modern">
          @csrf
          <div class="form-grid">
            <div class="form-group">
              <label for="name">Full Name</label>
              <input type="text" id="name" name="name" required value="{{ old('name') }}" placeholder="John Doe">
              @error('name')
                <span class="error-text">{{ $message }}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}" placeholder="+62 812-3456-7890">
              @error('phone')
                <span class="error-text">{{ $message }}</span>
              @enderror
            </div>
          </div>

          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required value="{{ old('email') }}" placeholder="john@example.com">
            @error('email')
              <span class="error-text">{{ $message }}</span>
            @enderror
          </div>

          <div class="form-group">
            <label for="service">Service Type</label>
            <select id="service" name="service" class="form-select">
              <option value="">Select a service</option>
              <option value="wash-fold">Wash & Fold</option>
              <option value="wash-iron">Wash & Iron</option>
              <option value="express">Express Service</option>
              <option value="dry-clean">Dry Cleaning</option>
              <option value="bed-linen">Bed Linen</option>
              <option value="shoes">Shoes & Bags</option>
            </select>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" required placeholder="Tell us about your laundry needs...">{{ old('message') }}</textarea>
            @error('message')
              <span class="error-text">{{ $message }}</span>
            @enderror
          </div>

          <button type="submit" class="btn-submit-modern">
            <span>Send Message</span>
            <i class="fas fa-paper-plane"></i>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- JavaScript -->
<script>
// Smooth scroll
function scrollToSection(selector) {
  const element = document.querySelector(selector);
  if (element) {
    element.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

// FAQ Toggle
document.addEventListener('DOMContentLoaded', function() {
  // FAQ functionality
  const faqItems = document.querySelectorAll('.faq-item');
  
  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    
    question.addEventListener('click', function() {
      const isActive = item.classList.contains('active');
      
      // Close all FAQs
      faqItems.forEach(faq => faq.classList.remove('active'));
      
      // Open clicked FAQ if it wasn't active
      if (!isActive) {
        item.classList.add('active');
      }
    });
  });

  // Contact form
  const contactForm = document.getElementById('contactForm');
  const successMessage = document.getElementById('successMessage');

  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      // Let form submit normally to Laravel
      // Add visual feedback
      const submitBtn = this.querySelector('.btn-submit-modern');
      submitBtn.innerHTML = '<span>Sending...</span><i class="fas fa-spinner fa-spin"></i>';
    });

    // Form validation
    const inputs = contactForm.querySelectorAll('input, textarea, select');
    
    inputs.forEach(input => {
      input.addEventListener('blur', function() {
        if (this.hasAttribute('required') && !this.value.trim()) {
          this.classList.add('error');
        } else {
          this.classList.remove('error');
        }
      });

      input.addEventListener('focus', function() {
        this.classList.remove('error');
      });
    });

    // Phone formatting
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
      phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        
        if (value.startsWith('0')) {
          value = '62' + value.substring(1);
        } else if (!value.startsWith('62') && value.length > 0) {
          value = '62' + value;
        }
        
        if (value) {
          this.value = '+' + value;
        }
      });
    }

    // Email validation
    const emailInput = document.getElementById('email');
    if (emailInput) {
      emailInput.addEventListener('blur', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (this.value && !emailRegex.test(this.value)) {
          this.classList.add('error');
        }
      });
    }
  }

  // Navbar scroll effect
  const navbar = document.querySelector('.navbar');
  let lastScroll = 0;

  window.addEventListener('scroll', function() {
    const currentScroll = window.pageYOffset;

    if (currentScroll > 100) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }

    lastScroll = currentScroll;
  });

  // Scroll animations
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
  };

  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-in');
      }
    });
  }, observerOptions);

  // Observe elements
  const animateElements = document.querySelectorAll('.service-card, .step-item, .testimonial-card, .feature-item');
  animateElements.forEach(el => observer.observe(el));
});
</script>

@endsection