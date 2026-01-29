<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color: #e0e0e0;
      margin: 0;
    }
    .login-container {
      display: flex;
      width: 1000px;
      height: 550px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }
    /* Left side: White background for the form */
    .login-form {
      width: 50%;
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: #fff;
    }
    .form-control {
        border: 2px solid rgb(83, 151, 223);
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
    }
    .btn-primary {
        background-color: rgb(83, 151, 223);
        border: none;
        border-radius: 8px;
        padding: 12px 30px; /* Adjust horizontal padding as needed */
        font-size: 18px;
        transition: background-color 0.3s;
        display: block;
        margin: 20px auto 0;
    }
    .btn-primary:hover {
        background-color: rgb(83, 151, 223);
    }
    /* Remove bottom links */
    .bottom-links {
      display: none;
    }

    /* Right side: Multi-stop gradient background for the video */
    .login-image {
      width: 50%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(
        to left,
        #57B2CA 33%,  /* Teal */
        #AEF2F9 66%,  /* Light Aqua */
        #F0F8F8 100%  /* Very Light Aqua */
      );
    }
    .video-wrapper {
      width: 90%;
      height: 90%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .video-wrapper iframe {
      width: 100%;
      height: 50%;
      border-radius: 10px;
      border: none;
    }
    .form-group {
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <!-- Left: Login Form -->
    <div class="login-form">
      <div class="text-center">
        <img src="{{ asset('images/download (2).png') }}" alt="Logo" width="120">
        <h4 class="mt-3">Sign in to continue</h4>
      </div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">Enter your email</label>
          <input type="email" class="form-control" name="email" required value="{{ old('email') }}">
        </div>

        <div class="form-group">
          <label class="form-label">Enter your password</label>
          <input type="password" class="form-control" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Sign in</button>
      </form>
    </div>

    <!-- Right: Video Container with Gradient -->
    <div class="login-image">
      <div class="video-wrapper">
        <iframe
          src="https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/watch/?v=4277805202312146&show_text=false&autoplay=1&mute=1"
          allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
          allowfullscreen>
        </iframe>
      </div>
    </div>
  </div>
</body>
</html>
