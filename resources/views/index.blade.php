<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Icons & Swiper -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <!-- Bootstrap for responsiveness only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <link rel="stylesheet" href="style.css" />
  <title>Global Coaches — Home</title>
</head>
<body>
  <nav>
    <div class="nav__header">
      <div class="nav__logo">
        <a href="index" class="logo">Global Coaches</a>
      </div>
      <div class="nav__menu__btn" id="menu-btn">
        <i class="ri-menu-line"></i>
      </div>
    </div>
    <ul class="nav__links" id="nav-links">
      <li><a href="index" class="active">HOME</a></li>
      <li><a href="about">ABOUT</a></li>
      <li><a href="book">BOOK TRIP</a></li>
      <li><a href="admin">ADMIN</a></li>
      
    </ul>
    <div class="nav__btns">
      <a class="btn" href="book.html">BOOK TRIP</a>
    </div>
  </nav>

  <header id="home">
    <div class="header__container">
      <div class="header__content">
        <p>TRAVEL WESTERN UGANDA WITH EASE</p>
        <h1>Reliable Buses from Kampala to Mbarara, Bushenyi & Ishaka</h1>
        <div class="header__btns">
          <a class="btn" href="book.html">Book A Trip Now</a>
          
        </div>
      </div>
      <div class="header__image">
        <img src="img/bus.png" alt="Global Coaches Bus" />
      </div>
    </div>
  </header>

  <section class="section__container destination__container" id="routes">
    <h2 class="section__header">Popular Routes & Prices</h2>
    <p class="section__description">
      Daily departures from Kampala to Western Uganda
    </p>
    <div class="destination__grid">
      <div class="destination__card">
        <img src="img/mba.jpg" alt="Kampala - Mbarara" />
        <div class="destination__card__details">
          <div>
            <h4>Kampala → Mbarara</h4>
            <p>Approx. 270 km | Est. 4–5 hrs</p>
          </div>
          <div class="destination__ratings">
            <span class="pill">UGX 35,000</span>
          </div>
        </div>
      </div>
      <div class="destination__card">
        <img src="img/bush.jpg" alt="Kampala - Bushenyi" />
        <div class="destination__card__details">
          <div>
            <h4>Kampala → Bushenyi</h4>
            <p>Approx. 320 km | Est. 5–6 hrs</p>
          </div>
          <div class="destination__ratings">
            <span class="pill">UGX 45,000</span>
          </div>
        </div>
      </div>
      <div class="destination__card">
        <img src="img/isha.jpg" alt="Kampala - Ishaka" />
        <div class="destination__card__details">
          <div>
            <h4>Kampala → Ishaka</h4>
            <p>Approx. 330 km | Est. 5–6 hrs</p>
          </div>
          <div class="destination__ratings">
            <span class="pill">UGX 50,000</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section__container journey__container" id="tour">
    <h2 class="section__header">Bus Travel, the Easy Way!</h2>
    <p class="section__description">Plan, book, and ride — no stress.</p>
    <div class="journey__grid">
      <div class="journey__card">
        <div class="journey__card__bg">
          <span><i class="ri-bookmark-3-line"></i></span>
          <h4>Seamless Booking</h4>
        </div>
        <div class="journey__card__content">
          <span><i class="ri-bookmark-3-line"></i></span>
          <h4>One-click Seat Booking</h4>
          <p>Skip queues and book your seat online. Instant confirmation.</p>
        </div>
      </div>

      <div class="journey__card">
        <div class="journey__card__bg">
          <span><i class="ri-time-line"></i></span>
          <h4>Reliable Schedules</h4>
        </div>
        <div class="journey__card__content">
          <span><i class="ri-time-line"></i></span>
          <h4>Daily Departures</h4>
          <p>Morning & evening buses from Kampala. Arrive on time, every time.</p>
        </div>
      </div>

      <div class="journey__card">
        <div class="journey__card__bg">
          <span><i class="ri-shield-check-line"></i></span>
          <h4>Safe & Comfortable</h4>
        </div>
        <div class="journey__card__content">
          <span><i class="ri-shield-check-line"></i></span>
          <h4>Comfort You Can Trust</h4>
          <p>Airy seats, professional drivers, and support when you need it.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section__container showcase__container" id="package">
    <div class="showcase__image">
      <img src="img/bb.jpg" alt="showcase" />
    </div>
    <div class="showcase__content">
      <h4>Enjoy the Journey</h4>
      <p>Travel affordably from Kampala to Mbarara, Bushenyi, and Ishaka.</p>
      <p>Flexible schedules and a smooth online booking experience.</p>
      <div class="showcase__btn">
        <a class="btn" href="book.html">
          BOOK A BUS NOW
          <span><i class="ri-arrow-right-line"></i></span>
        </a>
      </div>
    </div>
  </section>

  <section class="section__container banner__container">
    <div class="banner__card">
      <h4>10+</h4>
      <p>Years Experience</p>
    </div>
    <div class="banner__card">
      <h4>12k</h4>
      <p>Happy Clients</p>
    </div>
    <div class="banner__card">
      <h4>4.8</h4>
      <p>Overall Ratings</p>
    </div>
  </section>

  <footer id="contact">
    <div class="section__container footer__container">
      <div class="footer__col">
        <div class="footer__logo">
          <a href="index.html" class="logo">Global Coaches</a>
        </div>
        <p>Book your next journey from Kampala to Western Uganda with confidence.</p>
        <ul class="footer__socials">
          <li><a href="#!"><i class="ri-facebook-fill"></i></a></li>
          <li><a href="#!"><i class="ri-instagram-line"></i></a></li>
          <li><a href="#!"><i class="ri-youtube-line"></i></a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h4>Quick Links</h4>
        <ul class="footer__links">
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About</a></li>
          <li><a href="book.html">Book Trip</a></li>
          <li><a href="admin.html">Admin</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h4>Contact Us</h4>
        <ul class="footer__links">
          <li><a href="#"><span><i class="ri-phone-fill"></i></span> +256 752 555610</a></li>
          <li><a href="#"><span><i class="ri-mail-line"></i></span> support@globalcoaches.ug</a></li>
          <li><a href="#"><span><i class="ri-map-pin-2-fill"></i></span> Namirembe Road, Kampala</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h4>Subscribe</h4>
        <form action="#!">
          <input type="text" placeholder="Enter your email" />
          <button class="btn" type="button">Subscribe</button>
        </form>
      </div>
    </div>
    <div class="footer__bar">
      © 2025 Global Coaches. All rights reserved.
    </div>
  </footer>

  <script src="https://unpkg.com/scrollreveal"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <!-- Bootstrap JS (for menu collapse if needed) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="main.js"></script>
</body>
</html>
