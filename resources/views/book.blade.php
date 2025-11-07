<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
  <title>Global Coaches — Book Trip</title>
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
      <li><a href="index">HOME</a></li>
      <li><a href="about">ABOUT</a></li>
      <li><a href="book" class="active">BOOK TRIP</a></li>
      <li><a href="admin">ADMIN</a></li>
      
    </ul>
    <div class="nav__btns">
      <a class="btn" href="book">BOOK TRIP</a>
    </div>
  </nav>

  <section class="section__container booking__container">
    <h2 class="section__header">Book Your Ticket</h2>
    <p class="section__description">Fill in your travel details below.</p>

    <!-- Replace action with your Laravel route later, e.g. action="{{ route('bookings.store') }}" -->
  <form class="booking__form" action="{{ route('bookings.store') }}" method="POST">

      @csrf
      <div class="form__grid">
        <div class="form__group">
          <label>Full Name</label>
          <input type="text" name="name" placeholder="Enter your name" required />
        </div>

        <div class="form__group">
          <label>Phone Number</label>
          <input type="text" name="phone" placeholder="07XXXXXXXX" required />
        </div>

        <div class="form__group">
          <label>Route</label>
          <select name="route" required>
            <option value="">-- Select Route --</option>
            <option value="Kampala - Mbarara">Kampala - Mbarara (UGX 35,000)</option>
            <option value="Kampala - Bushenyi">Kampala - Bushenyi (UGX 45,000)</option>
            <option value="Kampala - Ishaka">Kampala - Ishaka (UGX 50,000)</option>
          </select>
        </div>

        <div class="form__group">
          <label>Travel Date</label>
          <input type="date" name="travel_date" required />
        </div>

        <div class="form__group">
          <label>Seats</label>
          <input type="number" name="seats" min="1" max="5" value="1" required />
        </div>
      </div>

      <button class="btn" type="submit">Submit Booking</button>
    </form>

   
  </section>

  <footer class="mt-5">
    <div class="section__container footer__container">
      <div class="footer__logo"><a href="index.html" class="logo">Global Coaches</a></div>
      <p>Reliable routes: Kampala → Mbarara, Bushenyi, Ishaka.</p>
    </div>
    <div class="footer__bar">© 2025 Global Coaches. All rights reserved.</div>
  </footer>

  <script src="https://unpkg.com/scrollreveal"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="main.js"></script>
</body>
</html>
 