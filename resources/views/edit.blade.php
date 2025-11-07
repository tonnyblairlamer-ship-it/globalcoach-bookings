<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

  <div class="container">
    <h2 class="mb-4 text-center">Edit Booking</h2>

    <form action="{{ route('update', $home->id) }}" method="POST">
      @csrf
      @method('PATCH')

      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" name="name" value="{{ $home->name }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" class="form-control" name="phone" value="{{ $home->phone }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Route</label>
        <select name="route" class="form-control" required>
          <option value="Kampala - Mbarara" {{ $home->route == 'Kampala - Mbarara' ? 'selected' : '' }}>Kampala - Mbarara (UGX 35,000)</option>
          <option value="Kampala - Bushenyi" {{ $home->route == 'Kampala - Bushenyi' ? 'selected' : '' }}>Kampala - Bushenyi (UGX 45,000)</option>
          <option value="Kampala - Ishaka" {{ $home->route == 'Kampala - Ishaka' ? 'selected' : '' }}>Kampala - Ishaka (UGX 50,000)</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Travel Date</label>
        <input type="date" class="form-control" name="travel_date" value="{{ $home->travel_date }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Seats</label>
        <input type="number" class="form-control" name="seats" value="{{ $home->seats }}" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Update Booking</button>
    </form>
  </div>

</body>
</html>
