<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <!-- link css -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <div class="logo">Dashboard</div>
    <div class="user-menu">
      <span class="user-btn">{{ Auth::user()->name }}</span>

      <!-- Logout Form -->
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
      </form>
    </div>
  </div>

  <div class="container">
    <!-- Dashboard Section -->
    <div class="card">
      <h1>Dashboard</h1>
      <p>You're logged in!</p>
    </div>

    <!-- Profile Section -->
    <div class="card">
      <h2>Profile Information</h2>
      <p>Update your account's profile information and email address.</p>
      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" value="{{ Auth::user()->name }}">
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" value="{{ Auth::user()->email }}">
      </div>
      <button>SAVE</button>
    </div>

    <!-- Password Section -->
    <div class="card">
      <h2>Update Password</h2>
      <p>Ensure your account is using a long, random password to stay secure.</p>
      <div class="form-group">
        <label for="current">Current Password</label>
        <input type="password" id="current">
      </div>
      <div class="form-group">
        <label for="new">New Password</label>
        <input type="password" id="new">
      </div>
      <div class="form-group">
        <label for="confirm">Confirm Password</label>
        <input type="password" id="confirm">
      </div>
      <button>SAVE</button>
    </div>
  </div>

</body>
</html>
