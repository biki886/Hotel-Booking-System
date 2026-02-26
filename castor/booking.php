<?php
// booking.php — Castor Retreat Reservation Enquiry
session_start();

// Generate CAPTCHA
if (empty($_SESSION['captcha'])) {
  $_SESSION['captcha'] = strtoupper(substr(md5(rand()), 0, 5));
}

// Flash messages
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error']   ?? '';
unset($_SESSION['success'], $_SESSION['error']);

// Pre-fill hotel from URL
$preHotel = isset($_GET['hotel']) ? (int)$_GET['hotel'] : 0;

// Hotels & Rooms data
$hotels = [
  1 => [
    'name'  => 'Hotel Surya Grand Siliguri By Castor',
    'city'  => 'Siliguri',
    'rooms' => [
      'Deluxe Room',
      'Super Deluxe Room',
      'Junior Suite',
      'Executive Suite',
      'Presidential Suite',
    ]
  ],
  2 => [
    'name'  => 'Hotel Surya Grand – Eco Retreat By Castor, Bagdogra',
    'city'  => 'Bagdogra',
    'rooms' => [
      'Eco Comfort Room',
      'Garden View Room',
      'Pool Side Room',
      'Eco Suite',
    ]
  ],
  3 => [
    'name'  => 'Hotel Surya Grand – Dzongkar Residency By Castor, Gangtok',
    'city'  => 'Gangtok',
    'rooms' => [
      'Hill View Standard Room',
      'Kanchenjunga View Deluxe',
      'Mountain Suite',
      'Royal Penthouse Suite',
    ]
  ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservation Enquiry | Castor Retreat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Flatpickr for date picker -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="booking.css">
</head>
<body class="booking-body">

<!-- ══════════════════════════════════════════════════
     HEADER
══════════════════════════════════════════════════ -->
<header class="main-header">
  <div class="topbar d-none d-lg-block">
    <div class="container-fluid px-5">
      <div class="d-flex align-items-center justify-content-between">
        <span class="label-sm text-white opacity-50">A Journey Through India's Wild Heart Awaits You</span>
        <div class="d-flex align-items-center gap-4">
          <a href="tel:+919144401072" style="color:rgba(255,255,255,0.7); text-decoration:none; font-family:'Poppins',sans-serif; font-size:0.72rem;"><i class="fas fa-phone me-1"></i>+91 91444 01072</a>
          <span style="color:rgba(255,255,255,0.2);">|</span>
          <a href="mailto:castorretreat@gmail.com" style="color:rgba(255,255,255,0.7); text-decoration:none; font-family:'Poppins',sans-serif; font-size:0.72rem;"><i class="fas fa-envelope me-1"></i>castorretreat@gmail.com</a>
        </div>
      </div>
    </div>
  </div>
  <nav class="main-nav d-none d-lg-block">
    <div class="container-fluid px-5">
      <div class="d-flex align-items-center position-relative" style="min-height:80px;">
        <a href="index.html" class="nav-brand me-5">
          <img src="https://www.castorretreat.com/images/logo-white.png" alt="Castor Retreat">
        </a>
        <div class="d-flex align-items-center flex-grow-1 justify-content-center gap-0" style="padding-right:160px;">
          <a href="index.html" class="nav-link-item">Home</a>
          <span class="nav-sep">|</span>
          <div class="nav-dropdown">
            <a href="#" class="nav-link-item">Hotels <i class="fas fa-chevron-down ms-1" style="font-size:0.55rem;"></i></a>
            <ul class="nav-dropdown-menu">
              <li><a href="booking.php?hotel=1">Hotel Surya Grand Siliguri By Castor</a></li>
              <li><a href="booking.php?hotel=2">Hotel Surya Grand – Eco Retreat Bagdogra</a></li>
              <li><a href="booking.php?hotel=3">Dzongkar Residency Gangtok</a></li>
            </ul>
          </div>
          <span class="nav-sep">|</span>
          <a href="index.html#dining" class="nav-link-item">Dining</a>
          <span class="nav-sep">|</span>
          <a href="index.html#meetings" class="nav-link-item">Meetings</a>
          <span class="nav-sep">|</span>
          <a href="index.html#offers" class="nav-link-item">Offers</a>
          <span class="nav-sep">|</span>
          <a href="index.html#contact" class="nav-link-item">Contact</a>
        </div>
        <div class="ribbon-wrap">
          <a href="booking.php" class="ribbon-btn" style="background:var(--gold-dark);">
            Reservation<br>Enquiry
            <i class="fas fa-chevron-down" style="font-size:0.7rem; margin-top:4px;"></i>
          </a>
        </div>
      </div>
    </div>
  </nav>
  <!-- Mobile -->
  <div class="mobile-bar d-lg-none">
    <a href="index.html"><img src="https://www.castorretreat.com/images/logo-white.png" alt="Castor Retreat" style="height:44px;"></a>
    <button class="hamburger-btn" id="mobileToggle"><span></span><span></span><span></span></button>
  </div>
  <div class="mobile-menu d-lg-none" id="mobileMenu">
    <a href="index.html">Home</a>
    <a href="booking.php?hotel=1">Hotel Siliguri</a>
    <a href="booking.php?hotel=2">Hotel Bagdogra</a>
    <a href="booking.php?hotel=3">Hotel Gangtok</a>
    <a href="index.html#contact">Contact</a>
  </div>
</header>


<!-- ══════════════════════════════════════════════════
     BOOKING HERO
══════════════════════════════════════════════════ -->
<section class="booking-hero">
  <div class="container">
    <div class="booking-hero-content">
      <span class="section-eyebrow">Castor Retreat</span>
      <h1 class="booking-hero-title">Reservation Enquiry</h1>
      <p class="booking-hero-sub">Plan your perfect stay — we'll take care of the rest</p>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════
     BOOKING FORM BODY
══════════════════════════════════════════════════ -->
<div class="booking-wrapper">
  <div class="row g-4 align-items-start">

    <!-- ── FORM COLUMN ──────────────────────────────── -->
    <div class="col-lg-8">
      <div class="booking-card">

        <!-- Card Header -->
        <div class="booking-card-header">
          <div class="booking-card-header-icon"><i class="fas fa-calendar-check"></i></div>
          <div>
            <div class="booking-card-header-title">Booking Details</div>
            <div class="booking-card-header-sub">Fill in your stay preferences below</div>
          </div>
        </div>

        <!-- Form Body -->
        <div class="booking-form-body">

          <?php if ($success): ?>
          <div class="form-message success">
            <i class="fas fa-check-circle fa-lg"></i>
            <?= htmlspecialchars($success) ?>
          </div>
          <?php endif; ?>

          <?php if ($error): ?>
          <div class="form-message error">
            <i class="fas fa-exclamation-circle fa-lg"></i>
            <?= htmlspecialchars($error) ?>
          </div>
          <?php endif; ?>

          <form action="submit_booking.php" method="POST" id="bookingForm" novalidate>

            <!-- ── Section 1: Dates ──────────────────── -->
            <p class="form-section-label"><i class="fas fa-calendar-alt"></i> Stay Dates</p>

            <div class="date-range-wrapper mb-3">
              <div class="form-group-custom mb-0">
                <label class="form-label-custom">Check-In Date</label>
                <input type="text" name="checkin" id="checkin" class="form-control-custom" placeholder="Select date" required readonly>
                <i class="fas fa-calendar input-icon"></i>
              </div>
              <div class="date-range-arrow"><i class="fas fa-arrow-right"></i></div>
              <div class="form-group-custom mb-0">
                <label class="form-label-custom">Check-Out Date</label>
                <input type="text" name="checkout" id="checkout" class="form-control-custom" placeholder="Select date" required readonly>
                <i class="fas fa-calendar input-icon"></i>
              </div>
            </div>
            <div id="nightsDisplay" class="mb-4" style="display:none;">
              <span class="nights-badge" id="nightsText"></span>
            </div>

            <hr class="form-divider">

            <!-- ── Section 2: Hotel & Room ───────────── -->
            <p class="form-section-label"><i class="fas fa-hotel"></i> Hotel & Room Selection</p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom">Select Hotel</label>
                  <select name="hotel" id="hotelSelect" class="form-control-custom" required>
                    <option value="">— Choose a Hotel —</option>
                    <?php foreach ($hotels as $id => $h): ?>
                    <option value="<?= $id ?>" data-city="<?= htmlspecialchars($h['city']) ?>"
                      <?= $preHotel === $id ? 'selected' : '' ?>>
                      <?= htmlspecialchars($h['name']) ?>
                    </option>
                    <?php endforeach; ?>
                  </select>
                  <i class="fas fa-chevron-down input-icon"></i>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom">Select Room Type</label>
                  <select name="room" id="roomSelect" class="form-control-custom" required>
                    <option value="">— Select Hotel First —</option>
                  </select>
                  <i class="fas fa-chevron-down input-icon"></i>
                </div>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-md-4">
                <div class="form-group-custom">
                  <label class="form-label-custom">No. of Rooms</label>
                  <select name="rooms" class="form-control-custom" required>
                    <option value="">Room</option>
                    <?php for($i=1;$i<=10;$i++) echo "<option value='$i'>$i Room".($i>1?'s':'')."</option>"; ?>
                  </select>
                  <i class="fas fa-chevron-down input-icon"></i>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group-custom">
                  <label class="form-label-custom">Adults (+12 yrs)</label>
                  <select name="adults" class="form-control-custom" required>
                    <option value="">Adult</option>
                    <?php for($i=1;$i<=10;$i++) echo "<option value='$i'>$i Adult".($i>1?'s':'')."</option>"; ?>
                  </select>
                  <i class="fas fa-chevron-down input-icon"></i>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group-custom">
                  <label class="form-label-custom">Children (+2 yrs)</label>
                  <select name="children" class="form-control-custom">
                    <option value="0">No Children</option>
                    <?php for($i=1;$i<=6;$i++) echo "<option value='$i'>$i Child".($i>1?'ren':'')."</option>"; ?>
                  </select>
                  <i class="fas fa-chevron-down input-icon"></i>
                </div>
              </div>
            </div>

            <div class="form-group-custom">
              <label class="form-label-custom">Message / Special Requirements</label>
              <textarea name="message" class="form-control-custom" rows="3" placeholder="Any special requests, anniversaries, dietary needs..."></textarea>
            </div>

            <hr class="form-divider">

            <!-- ── Section 3: Personal Details ──────── -->
            <p class="form-section-label"><i class="fas fa-user"></i> Personal Details</p>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom">Full Name *</label>
                  <input type="text" name="full_name" class="form-control-custom" placeholder="Your full name" required>
                  <i class="fas fa-user input-icon"></i>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom">Phone Number *</label>
                  <input type="tel" name="phone" class="form-control-custom" placeholder="+91 00000 00000" required>
                  <i class="fas fa-phone input-icon"></i>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom">Email Address *</label>
                  <input type="email" name="email" class="form-control-custom" placeholder="your@email.com" required>
                  <i class="fas fa-envelope input-icon"></i>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom">Address</label>
                  <input type="text" name="address" class="form-control-custom" placeholder="City, State, Country">
                  <i class="fas fa-map-marker-alt input-icon"></i>
                </div>
              </div>
            </div>

            <hr class="form-divider">

            <!-- ── CAPTCHA ────────────────────────────── -->
            <div class="row g-3 align-items-end mb-4">
              <div class="col-auto">
                <label class="form-label-custom">Security Code</label>
                <div class="captcha-box">
                  <span class="captcha-code" id="captchaDisplay"><?= $_SESSION['captcha'] ?></span>
                  <button type="button" class="captcha-refresh" id="refreshCaptcha" title="Refresh">
                    <i class="fas fa-sync-alt"></i>
                  </button>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group-custom mb-0">
                  <label class="form-label-custom">Enter Code *</label>
                  <input type="text" name="captcha_input" class="form-control-custom" placeholder="Enter code above" required autocomplete="off" style="text-transform:uppercase; letter-spacing:4px;">
                </div>
              </div>
            </div>

            <!-- ── Consent ────────────────────────────── -->
            <div class="consent-box mb-4">
              <input type="checkbox" id="consent" name="consent" required>
              <label for="consent">By submitting this form you agree to Castor Retreat's <a href="#">Privacy Policy</a> and <a href="#">Terms & Conditions</a>.</label>
            </div>

            <!-- ── Submit ─────────────────────────────── -->
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Send Enquiry
              </button>
              <span style="font-family:'Poppins',sans-serif; font-size:0.75rem; color:#aaa;">
                <i class="fas fa-lock me-1"></i> Your information is secure with us
              </span>
            </div>

          </form>
        </div><!-- /booking-form-body -->
      </div><!-- /booking-card -->
    </div><!-- /col-lg-8 -->


    <!-- ── SIDEBAR ─────────────────────────────────────── -->
    <div class="col-lg-4">
      <div class="booking-sidebar">

        <!-- Our Hotels -->
        <div class="sidebar-card">
          <div class="sidebar-card-title"><i class="fas fa-hotel me-2"></i>Our Hotels</div>
          <?php foreach ($hotels as $id => $h): ?>
          <div class="sidebar-hotel-item">
            <div class="sidebar-hotel-name"><?= htmlspecialchars($h['name']) ?></div>
            <div class="sidebar-hotel-loc"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($h['city']) ?></div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Why Castor -->
        <div class="sidebar-card">
          <div class="sidebar-card-title"><i class="fas fa-star me-2"></i>Why Choose Castor</div>
          <ul class="sidebar-info-list">
            <li><i class="fas fa-check-circle"></i>Complimentary Wi-Fi across all properties</li>
            <li><i class="fas fa-check-circle"></i>24/7 concierge & guest support</li>
            <li><i class="fas fa-check-circle"></i>In-house dining with regional cuisine</li>
            <li><i class="fas fa-check-circle"></i>Best rate guarantee — direct booking</li>
            <li><i class="fas fa-check-circle"></i>Airport transfers available on request</li>
            <li><i class="fas fa-check-circle"></i>Event & banquet spaces at all properties</li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="sidebar-contact">
          <p class="form-section-label mb-3" style="color:var(--gold);"><i class="fas fa-headset me-2"></i>Need Help?</p>
          <p><i class="fas fa-phone me-2" style="color:var(--gold);"></i><a href="tel:+919144401072">+91 91444 01072</a></p>
          <p><i class="fas fa-envelope me-2" style="color:var(--gold);"></i><a href="mailto:castorretreat@gmail.com">castorretreat@gmail.com</a></p>
          <p style="margin-top:16px; font-size:0.75rem; color:rgba(255,255,255,0.4);">Our team responds within 2-4 hours during business hours.</p>
        </div>

      </div>
    </div>

  </div>
</div><!-- /booking-wrapper -->


<!-- ══════════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════ -->
<footer class="site-footer" id="contact">
  <div class="container-fluid px-5">
    <div class="row g-5">

      <!-- Brand & Address -->
      <div class="col-lg-4">
        <div class="footer-brand">
          <img src="https://www.castorretreat.com/images/logo-white.png" alt="Castor Retreat">
        </div>
        <div class="footer-address">
          <strong>Hotel Surya Grand Siliguri By Castor</strong>
          Nanak Plaza, Sevoke Road - Church Road Crossing, Siliguri 734001
        </div>
        <div class="footer-address">
          <strong>Hotel Surya Grand – Eco Retreat By Castor, Bagdogra</strong>
          Near Bagdogra International Airport, Bagdogra 734014
        </div>
        <div class="footer-address">
          <strong>Hotel Surya Grand – Dzongkar Residency By Castor, Gangtok</strong>
          MG Marg, Gangtok, Sikkim, India 737101
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-4">
        <div class="row">
          <div class="col-6">
            <p class="footer-heading">Quick Links</p>
            <ul class="footer-links">
              <li><a href="index.html">Home</a></li>
              <li><a href="#">About Us</a></li>
              <li><a href="#">Career</a></li>
              <li><a href="#">FAQs</a></li>
              <li><a href="#">Blog</a></li>
              <li><a href="#">Testimonials</a></li>
              <li><a href="#">Privacy Policy</a></li>
              <li><a href="#">Terms & Conditions</a></li>
              <li><a href="#">Cancellation & Refund</a></li>
            </ul>
          </div>
          <div class="col-6">
            <p class="footer-heading">Experience</p>
            <ul class="footer-links">
              <li><a href="#">Our Hotels</a></li>
              <li><a href="booking.php">Reservation Enquiry</a></li>
              <li><a href="#">Dining in Castor</a></li>
              <li><a href="#">Meetings in Castor</a></li>
              <li><a href="#">Explore Gallery</a></li>
              <li><a href="#">Promotional Offers</a></li>
              <li><a href="#">Siliguri</a></li>
              <li><a href="#">Gangtok</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Contact -->
      <div class="col-lg-4">
        <p class="footer-heading">Get In Touch</p>
        <div class="footer-contact mb-3">
          <p><i class="fas fa-phone me-2" style="color:var(--gold);"></i><a href="tel:+919144401072">+91 91444 01072</a></p>
          <p><i class="fas fa-envelope me-2" style="color:var(--gold);"></i><a href="mailto:castorretreat@gmail.com">castorretreat@gmail.com</a></p>
        </div>
        <p class="footer-heading mt-4">Follow Us</p>
        <div class="footer-socials">
          <a href="#" class="fsoc"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="fsoc"><i class="fab fa-instagram"></i></a>
          <a href="#" class="fsoc"><i class="fab fa-x-twitter"></i></a>
          <a href="#" class="fsoc"><i class="fab fa-whatsapp"></i></a>
        </div>
        <div class="mt-4">
          <a href="booking.php" class="btn-gold" style="display:block; text-align:center;">Make a Reservation</a>
        </div>
      </div>
    </div>

    <hr class="footer-divider">
    <div class="row align-items-center">
      <div class="col-md-6">
        <p class="footer-bottom" style="padding:0; margin:0; background:none;">
          <span style="font-family:'Poppins',sans-serif; font-size:0.72rem; color:rgba(255,255,255,0.3);">
            Copyright &copy; <span id="footerYear"></span> Castor Retreat. All rights reserved.
          </span>
        </p>
      </div>
      <div class="col-md-6 text-md-end mt-2 mt-md-0">
        <span style="font-family:'Poppins',sans-serif; font-size:0.72rem; color:rgba(255,255,255,0.25);" id="liveTime"></span>
      </div>
    </div>
  </div>
  <div class="footer-bottom mt-4" style="text-align:center;">
    <!-- extra bottom stripe -->
  </div>
</footer>

<!-- Back to Top -->
<button id="backToTop" title="Back to Top"><i class="fas fa-arrow-up"></i></button>


<!-- ══════════════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════════════ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── HERO SLIDER
(function() {
  const slides = document.querySelectorAll('.hero-slide');
  const dots   = document.querySelectorAll('.hero-dot');
  let current  = 0, timer;

  function goTo(idx) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = (idx + slides.length) % slides.length;
    slides[current].classList.add('active');
    dots[current].classList.add('active');
  }

  dots.forEach(d => d.addEventListener('click', () => {
    clearInterval(timer);
    goTo(+d.dataset.slide);
    timer = setInterval(() => goTo(current + 1), 6000);
  }));

  timer = setInterval(() => goTo(current + 1), 6000);
})();

// ── SCROLL REVEAL
(function() {
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => obs.observe(el));
})();

// ── BACK TO TOP
(function() {
  const btn = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    btn.classList.toggle('show', window.scrollY > 300);
  });
  btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();

// ── MOBILE MENU
document.getElementById('mobileToggle').addEventListener('click', function() {
  const menu = document.getElementById('mobileMenu');
  menu.classList.toggle('open');
});

// ── LIVE CLOCK + YEAR
function tick() {
  document.getElementById('liveTime').textContent = new Date().toLocaleTimeString('en-IN', { hour12: true });
}
setInterval(tick, 1000); tick();
document.getElementById('footerYear').textContent = new Date().getFullYear();
</script>

</body>


<!-- ══════════════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════════════ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
// ── Hotel → Room data (mirrors PHP)
const hotelRooms = <?= json_encode(array_map(fn($h) => $h['rooms'], $hotels)) ?>;

// ── Date Picker
const today    = new Date();
const tomorrow = new Date(today); tomorrow.setDate(today.getDate() + 1);

const checkinPicker = flatpickr('#checkin', {
  minDate: 'today',
  dateFormat: 'd M Y',
  onChange: function(selectedDates) {
    const nextDay = new Date(selectedDates[0]);
    nextDay.setDate(nextDay.getDate() + 1);
    checkoutPicker.set('minDate', nextDay);
    checkoutPicker.set('defaultDate', nextDay);
    if (checkoutPicker.selectedDates[0] && checkoutPicker.selectedDates[0] <= selectedDates[0]) {
      checkoutPicker.setDate(nextDay);
    }
    updateNights();
  }
});

const checkoutPicker = flatpickr('#checkout', {
  minDate: tomorrow,
  dateFormat: 'd M Y',
  onChange: updateNights
});

function updateNights() {
  const ci = checkinPicker.selectedDates[0];
  const co = checkoutPicker.selectedDates[0];
  if (ci && co) {
    const nights = Math.round((co - ci) / (1000 * 60 * 60 * 24));
    if (nights > 0) {
      document.getElementById('nightsDisplay').style.display = 'block';
      document.getElementById('nightsText').textContent = nights + ' Night' + (nights > 1 ? 's' : '') + ' Stay';
    }
  }
}

// ── Hotel → Room select update
const hotelSel = document.getElementById('hotelSelect');
const roomSel  = document.getElementById('roomSelect');

function updateRooms() {
  const hotelId = hotelSel.value;
  roomSel.innerHTML = '';
  if (!hotelId) {
    roomSel.innerHTML = '<option value="">— Select Hotel First —</option>';
    return;
  }
  roomSel.innerHTML = '<option value="">— Choose a Room —</option>';
  const rooms = hotelRooms[hotelId];
  if (rooms) {
    rooms.forEach(r => {
      const opt = document.createElement('option');
      opt.value = r; opt.textContent = r;
      roomSel.appendChild(opt);
    });
  }
}
hotelSel.addEventListener('change', updateRooms);

// Pre-populate if hotel param in URL
<?php if ($preHotel): ?>
window.addEventListener('DOMContentLoaded', () => {
  hotelSel.value = '<?= $preHotel ?>';
  updateRooms();
});
<?php endif; ?>

// ── CAPTCHA refresh
document.getElementById('refreshCaptcha').addEventListener('click', function() {
  fetch('?refresh_captcha=1', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.text())
    .then(code => { document.getElementById('captchaDisplay').textContent = code; });
  this.querySelector('i').style.transform = 'rotate(360deg)';
  setTimeout(() => { this.querySelector('i').style.transform = ''; }, 400);
});

// ── Mobile Menu
document.getElementById('mobileToggle').addEventListener('click', function() {
  document.getElementById('mobileMenu').classList.toggle('open');
});

// ── Back to Top
const btt = document.getElementById('backToTop');
window.addEventListener('scroll', () => btt.classList.toggle('show', window.scrollY > 200));
btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

// ── Form client-side validation
document.getElementById('bookingForm').addEventListener('submit', function(e) {
  const required = this.querySelectorAll('[required]');
  let valid = true;
  required.forEach(f => {
    if (!f.value.trim()) {
      f.style.borderBottomColor = '#c0392b';
      valid = false;
    } else {
      f.style.borderBottomColor = '';
    }
  });
  if (!valid) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
});
</script>
</body>
</html>
<?php
// Handle CAPTCHA refresh AJAX
if (isset($_GET['refresh_captcha']) && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
  $_SESSION['captcha'] = strtoupper(substr(md5(rand()), 0, 5));
  echo $_SESSION['captcha'];
  exit;
}
?>
