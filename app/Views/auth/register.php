<!-- simspop_register.php -->

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi SIMS PPOB</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      height: 100vh;
    }

    .container {
      display: flex;
      flex: 1;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .brand .logo {
      width: 30px;   /* kecil */
      height: auto;
    }
    .left {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: #fff;
      padding: 40px;
    }

    .left h2 {
      margin-bottom: 20px;
    }

    .left form {
      width: 100%;
      max-width: 300px;
    }

    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 6px;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: #e53935;
      border: none;
      color: #fff;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .btn:hover {
      background: #c62828;
    }

    .error {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .right {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #fce4ec;
      background-size: cover;
    }

    .right img {
      width: 100%;
       object-fit: cover; 
    }

    /* 🔹 Responsive untuk tablet & HP */
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }

      .right {
        display: none; /* ilustrasi disembunyikan */
      }

      .left {
        width: 100%;
        max-width: 100%;
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left">
       <div class="brand">
        <img src="<?php echo base_url('assets/logo.png')?>" alt="Logo" class="logo">
        <span>SIMS PPOB</span>
      </div>
      <p>Lengkapi data untuk membuat akun</p>


      <form id="registerForm">
        <input type="email" name="email" placeholder="masukan email anda" required>
        <input type="text" name="first_name" placeholder="nama depan" required>
        <input type="text" name="last_name" placeholder="nama belakang" required>
        <input type="password" name="password" placeholder="buat password" required>
        <input type="password" name="confirm_password" placeholder="konfirmasi password" required>
        <button class="btn" type="submit">Registrasi</button>
      </form>

      <div id="result"></div>

      <p>Sudah punya akun? Login <a href="<?php echo base_url('auth/login') ?>" style="color: #e53935;">di sini</a></p>
    </div>

    <div class="right">
      <!-- Ganti path sesuai lokasi ilustrasi -->
      <img src="<?php echo base_url('assets/illustrasi login.png')?>" alt="Ilustrasi Registrasi">
    </div>
  </div>
</body>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  $("#registerForm").on("submit", function(e) {
    e.preventDefault(); // cegah reload

    // ambil data form
    let data = {
      email: $("input[name=email]").val(),
      first_name: $("input[name=first_name]").val(),
      last_name: $("input[name=last_name]").val(),
      password: $("input[name=password]").val()
    };

    // cek konfirmasi password dulu
    let confirmPassword = $("input[name=confirm_password]").val();
    if (data.password !== confirmPassword) {
      $("#result").html("<p style='color:red;'>Password tidak sama!</p>");
      return;
    }

    // kirim ke API
    $.ajax({
      url: "https://take-home-test-api.nutech-integrasi.com/registration",
      type: "POST",
      contentType: "application/json",
      data: JSON.stringify(data),
      success: function(res) {
        if (res.status === 0) {
          $("#result").html("<p style='color:green;'>" + res.message + "</p>");
          // redirect ke login kalau mau
          // window.location.href = "<?php echo base_url('auth/login') ?>";
        } else {
          $("#result").html("<p style='color:red;'>" + res.message + "</p>");
        }
      },
      error: function(xhr) {
        $("#result").html("<p style='color:red;'>" + xhr.responseJSON.message + "</p>");
      }
    });
  });
});
</script>
</html>
