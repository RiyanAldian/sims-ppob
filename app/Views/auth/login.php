<!-- simspop_login.php -->

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login SIMS PPOB</title>
  <style>
 body {
  margin: 0;
  font-family: Arial, sans-serif;
  display: flex;
  height: 100vh;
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

.container {
  display: flex;
  flex: 1;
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
  height: 100%;
  object-fit: cover;
}
/* 🔹 Tablet & HP */
@media (max-width: 768px) {
  body {
    height: auto;
  }

  .container {
    flex-direction: column;
  }

  .left {
    width: 100%;
    max-width: 100%;
    padding: 20px;
    box-shadow: none;
  }

  .right {
    display: none; /* sembunyikan gambar di layar kecil */
  }
}

/* 🔹 HP kecil */
@media (max-width: 480px) {
  .left h2 {
    font-size: 18px;
  }

  input, .btn {
    font-size: 14px;
    padding: 10px;
  }
   body {
    height: auto;
  }

  .container {
    flex-direction: column;
  }

  .left {
    width: 100%;
    max-width: 100%;
    padding: 20px;
    box-shadow: none;
  }
  
  .right {
    display: none; /* sembunyikan gambar di layar kecil */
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
      <p>Masuk atau buat akun untuk memulai</p>
      <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
      <?php endif; ?>
      <form id="loginForm">
        <?= csrf_field() ?>
        <input type="email" name="email" placeholder="masukan email anda" required>
        <input type="password" name="password" placeholder="masukan password anda" required>
        <button class="btn" type="submit">Masuk</button>
      </form>
      <div id="loginResult"></div>
      <p>Belum punya akun? <a href="<?php echo base_url('auth/register') ?>">registrasi di sini</a></p>
    </div>
    <div class="right">
      <!-- Ganti dengan gambar ilustrasi -->
      <img src="<?php echo base_url('assets/Illustrasi Login.png')?>" alt="Ilustrasi">
    </div>
  </div>
</body>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  $("#loginForm").on("submit", function(e) {
    e.preventDefault(); // cegah reload halaman

    let data = {
      email: $("input[name=email]").val(),
      password: $("input[name=password]").val()
    };

    $.ajax({
      url: "https://take-home-test-api.nutech-integrasi.com/login",
      type: "POST",
      contentType: "application/json",
      data: JSON.stringify(data),
      success: function(res) {
        if (res.status === 0) {
          // simpan token ke localStorage
          localStorage.setItem("token", res.data.token);
          $("#loginResult").html("<p style='color:green;'>" + res.message + "</p>");

          // redirect ke halaman dashboard (misalnya /dashboard)
          setTimeout(() => {
            window.location.href = "<?php echo base_url('home') ?>";
          }, 1500);
        } else {
          $("#loginResult").html("<p style='color:red;'>" + res.message + "</p>");
        }
      },
      error: function(xhr) {
        $("#loginResult").html("<p style='color:red;'>Terjadi kesalahan: " + xhr.responseJSON.message + "</p>");
      }
    });
  });
});
</script>

</html>
