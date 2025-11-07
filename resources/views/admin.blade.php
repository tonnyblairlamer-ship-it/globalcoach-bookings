<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
  <title>Global Coaches — Admin</title>
</head>
<body>
  <nav>
    <div class="nav__header">
      <div class="nav__logo">
        <a href="index.html" class="logo">Global Coaches</a>
      </div>
      <div class="nav__menu__btn" id="menu-btn">
        <i class="ri-menu-line"></i>
      </div>
    </div>
    <ul class="nav__links" id="nav-links">
      <li><a href="index">HOME</a></li>
      <li><a href="about">ABOUT</a></li>
      <li><a href="book">BOOK TRIP</a></li>
      <li><a href="admin" class="active">ADMIN</a></li>
      
    </ul>
    <div class="nav__btns">
      <a class="btn" href="book">BOOK TRIP</a>
    </div>
  </nav>

  <section class="section__container admin__container">
    <h2 class="section__header">Manage Bookings</h2>
   

    <div class="table__wrap">
      <table class="table table-striped table-hover align-middle">
        <thead class="table__head">
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Route</th>
            <th>Travel Date</th>
            <th>Seats</th>
            <th>Actions</th>
          </tr>
        </thead>
      <tbody>
  @foreach ($homes as $index => $home)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $home->name }}</td>
      <td>{{ $home->phone }}</td>
      <td>{{ $home->route }}</td>
      <td>{{ $home->travel_date }}</td>
      <td>{{ $home->seats }}</td>
      <td>
        <a href="{{ route('edit', $home->id) }}" class="btn btn-sm btn-warning">
          <i class="ri-pencil-line"></i> Edit
        </a>
        <form action="{{ route('delete', $home->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this booking?')">
            <i class="ri-delete-bin-6-line"></i> Delete
          </button>
        </form>
      </td>
    </tr>
  @endforeach
</tbody>


      </table>
    </div>
  </section>

  <footer class="mt-5">
    <div class="section__container footer__container">
      <div class="footer__logo"><a href="index.html" class="logo">Global Coaches</a></div>
      <p>Admin interface for viewing and managing bookings.</p>
    </div>
    <div class="footer__bar">© 2025 Global Coaches. All rights reserved.</div>
  </footer>

  <script src="https://unpkg.com/scrollreveal"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="main.js"></script>
</body>
</html>
