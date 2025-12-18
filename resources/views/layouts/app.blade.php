<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'TheTopSpot')</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <!-- Header -->
  <header class="navbar">
    <div class="container nav-container">
      <div class="logo">
        <a href="{{ url('/') }}"><img src="{{ asset('images/logo-light.png') }}" alt="Logo"></a>
      </div>
      <nav>
        <ul class="nav-links">
          <li><a href="{{ url('/#home') }}">Beranda</a></li>
          <li><a href="{{ url('/#testimonials') }}">Testimoni</a></li>
          <li><a href="{{ url('/#faq') }}">FAQ</a></li>
          <li><a href="{{ url('/#contact') }}">Kontak</a></li>
        </ul>
      </nav>
      <div class="nav-buttons">
        <button class="btn-primary"><a href="{{ url('http://127.0.0.1:8000/dashboard/login') }}">Login</a></button>
      </div>
    </div>
  </header>

  <!-- Content -->
  <main>
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="footer">
  <div class="container">
    <div class="footer-content">
      <div class="footer-main">
        
        <!-- Brand -->
        <div class="footer-brand">
          <div class="footer-logo">
            <img src="{{ asset('images/logo.png') }}" alt="CleanWave Logo" />
            <div class="footer-logo-text">
              <div class="footer-logo-main">
                <span class="footer-logo-pro">Clean</span><span class="footer-logo-cleaning">Wave</span>
              </div>
              <div class="footer-logo-subtitle">Laundry & Cleaning Services</div>
            </div>
          </div>
          <p class="footer-description">
            CleanWave siap menjaga pakaian Anda tetap bersih, wangi, dan rapi setiap hari.
          </p>
        </div>

        <!-- Sections -->
        <div class="footer-sections">
          <div class="footer-section">
            <h3 class="footer-section-title">Company</h3>
            <div class="footer-links">
              <a href="#about" class="footer-link">About Us</a>
              <a href="#services" class="footer-link">Services</a>
              <a href="#contact" class="footer-link">Contact</a>
            </div>
          </div>

          <div class="footer-section">
            <h3 class="footer-section-title">Support</h3>
            <div class="footer-links">
              <a href="#faq" class="footer-link">FAQ</a>
              <a href="#privacy" class="footer-link">Privacy Policy</a>
              <a href="#terms" class="footer-link">Terms & Conditions</a>
            </div>
          </div>

          <!-- Newsletter -->
          <div class="newsletter-section">
            <h3 class="footer-section-title">Newsletter</h3>
            <form class="newsletter-links">
              <input type="email" placeholder="Enter your email" class="form-control" required>
              <button type="submit" class="btn-primary-2">Send</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Bottom -->
      <div class="footer-bottom">
        <div class="footer-divider"></div>
        <p class="footer-copyright">
          © {{ date('Y') }} CleanWave. All Rights Reserved.
        </p>
      </div>
    </div>
  </div>
</footer>

</body>
</html>
