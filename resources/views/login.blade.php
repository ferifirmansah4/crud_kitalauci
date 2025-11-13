<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AppInventory | Login</title>

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">

  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(-45deg, #6a11cb, #a64dff, #ff66cc, #ff99cc);
      background-size: 400% 400%;
      animation: gradientFlow 15s ease infinite;
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }

    @keyframes gradientFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-box {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(25px);
      padding: 40px;
      border-radius: 25px;
      box-shadow: 0 0 25px rgba(255, 102, 204, 0.4), 0 0 40px rgba(166, 77, 255, 0.3);
      width: 380px;
      text-align: center;
      transition: 0.4s;
    }
    .login-box:hover {
      box-shadow: 0 0 35px rgba(255, 102, 204, 0.6), 0 0 55px rgba(166, 77, 255, 0.5);
      transform: translateY(-5px);
    }

    .login-logo img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      border: 3px solid rgba(255, 255, 255, 0.6);
      box-shadow: 0 0 20px rgba(255, 102, 204, 0.6);
      margin-bottom: 15px;
    }

    h3 {
      font-weight: 600;
      margin-bottom: 20px;
      text-shadow: 0 0 10px rgba(255,255,255,0.3);
    }

    .form-control {
      background: rgba(255, 255, 255, 0.15);
      border: none;
      border-radius: 15px;
      color: #fff;
      padding: 12px;
      margin-bottom: 15px;
      transition: all 0.3s ease;
    }
    .form-control::placeholder {
      color: rgba(255,255,255,0.8);
    }
    .form-control:focus {
      background: rgba(255, 255, 255, 0.25);
      box-shadow: 0 0 15px rgba(255, 102, 204, 0.6);
      outline: none;
    }

    .btn-login {
      background: linear-gradient(90deg, #a64dff, #ff66cc);
      border: none;
      border-radius: 15px;
      padding: 12px;
      width: 100%;
      color: #fff;
      font-weight: 600;
      transition: all 0.4s ease;
      box-shadow: 0 0 20px rgba(255, 102, 204, 0.4);
    }
    .btn-login:hover {
      background: linear-gradient(90deg, #ff66cc, #a64dff);
      box-shadow: 0 0 25px rgba(255, 102, 204, 0.7), 0 0 35px rgba(166, 77, 255, 0.7);
      transform: translateY(-2px);
    }

    .login-box-msg {
      margin-bottom: 15px;
      color: rgba(255,255,255,0.85);
    }

    .remember {
      color: #eee;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <div class="login-box">

      <h3> <b>kitalauci</b> Login</h3>

          <form action="{{ route('actionLogin') }}" method="POST">
      @csrf
      <input type="email" name="email" class="form-control" placeholder="Email" required>
      <input type="password" name="password" class="form-control" placeholder="Password" required>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="remember">
          <input type="checkbox" id="remember">
          <label for="remember">Ingat saya</label>
        </div>
      </div>

      <button type="submit" class="btn-login">Masuk</button>
    </form>
  </div>
    </div>





  <!-- jQuery -->
  <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
  <!-- Bootstrap -->
  <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    @if (session('success'))
      Swal.fire({
        icon: "success",
        title: "Berhasil!",
        text: "{{ session('success') }}",
        timer: 2000,
        showConfirmButton: false
      });
    @elseif (session('error'))
      Swal.fire({
        icon: "error",
        title: "Gagal!",
        text: "{{ session('error') }}",
        showConfirmButton: true
      });
    @endif
  </script>
</body>
</html>
