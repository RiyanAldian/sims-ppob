<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Top Up - SIMS PPOB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .balance-card {
      background-image: url("<?php echo base_url('assets/Background Saldo.png')?>");
      background-size: cover;
      background-repeat: no-repeat;
      color: white;
      border-radius: 1rem;
      min-height: 120px;
    }
    .nominal-btn {
      min-width: 100px;
      font-weight: 500;
      border-radius: 10px;
      padding: 10px 0;
    }
    .topup-btn {
      background-color: #e53935;
      color: white;
      font-weight: 600;
      border-radius: 10px;
      padding: 12px;
    }
    .topup-btn:hover {
      background-color: #c62828;
      color: #fff;
    }
  </style>



<style>
  /* Hilangkan spinner di Chrome, Safari, Edge */
  input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Hilangkan spinner di Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
</style>
</head>
<body>
  <!-- Navbar (WORKING toggler) -->
  <?php include 'layout/header.php'; ?>

  <!-- Content -->
  <div class="container my-5">
    <div class="row g-4">
      <div class="col-lg-12">
        <!-- Profile & Saldo -->
        <div class="row align-items-center g-3">
          <div class="col-md-4 d-flex align-items-center">
              <img class="rounded-circle me-3" id="profileImage" alt="Avatar" width="60" height="60">
            <div>
              <p class="mb-0">Selamat datang,</p>
              <h4 class="fw-bold mb-0"> 
                <span id="userName">...</span>
                <br>
              </h4>
            </div>
          </div>
          <div class="col-md-8">
            <div class="balance-card p-4 text-white">
              <small class="opacity-75">Saldo anda</small>
              <h2 class="fw-bold mb-1" id="balanceHide">Rp •••••••</h2>
              <h2 class="fw-bold mb-1" id="userBalance"></h2>
              <a  class="text-white text-decoration-underline small" id="viewBalance">Lihat Saldo</a>
            </div>
          </div>
        </div>

        <!-- Judul -->
         
        <h5 class="fw-bold mb-3">Silahkan masukkan <br>Nominal Top Up</h5>

        <!-- Form Top Up -->
        <form>
          <!-- Input -->
           <div class="row">
            <div class=" col-md-12 col-lg-8  mb-4">
                <div class="mb-3">
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="number" id="nominalInput" class="form-control" placeholder="masukkan nominal Top Up" min="0" required onkeyup="cekNominal()">

                   </div>
              </div>
                <!-- Submit -->
          <button type="button" class="btn btn-danger topup-btn w-100" id="topupButton" disabled>Top Up</button>
            </div>
            <div class=" col-md-12 col-lg-4 ">
                  <!-- Tombol Nominal -->
              <div class="row g-3 mb-4">
                <div class="col-6 col-md-4">
                  <button type="button" class="btn btn-outline-secondary w-100 nominal-btn" data-value="10000">Rp10.000</button>
                </div>
                <div class="col-6 col-md-4">
                  <button type="button" class="btn btn-outline-secondary w-100 nominal-btn" data-value="20000">Rp20.000</button>
                </div>
                <div class="col-6 col-md-4">
                  <button type="button" class="btn btn-outline-secondary w-100 nominal-btn" data-value="50000">Rp50.000</button>
                </div>
                <div class="col-6 col-md-4">
                  <button type="button" class="btn btn-outline-secondary w-100 nominal-btn" data-value="100000">Rp100.000</button>
                </div>
                <div class="col-6 col-md-4">
                  <button type="button" class="btn btn-outline-secondary w-100 nominal-btn" data-value="250000">Rp250.000</button>
                </div>
                <div class="col-6 col-md-4">
                  <button type="button" class="btn btn-outline-secondary w-100 nominal-btn" data-value="500000">Rp500.000</button>
                </div>
              </div>
            </div>
           </div>
       

      

        
        </form>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    $(document).ready(function() {

      
      // tidak boleh kurang dari 0
      $("#nominalInput").on("input", function () {

          if ($(this).val() < 0) {
              $(this).val(0); // otomatis reset ke 0
          }

          let val = $(this).val();

          // Kalau kosong, biarkan kosong
          if (val === "") return;

          // Hilangkan leading zero
          val = val.replace(/^0+/, "");

          // Jika kosong setelah dihapus nol, set ke 0
          if (val === "") val = "0";

          // Pastikan tidak negatif
          if (parseInt(val) < 0) val = "0";


        

          $(this).val(val);
      });

      $('#nominalInputHidden').on('input', function() {
          const value = $(this).val();
          if (value >= 10000) {
              $('#topupButton').prop('disabled', false);
          } else {
              $('#topupButton').prop('disabled', true);
          }
      });


      $(".nominal-btn").on("click", function(){
        const v = $(this).data("value");
        $("#nominalInput").val(new Intl.NumberFormat('id-ID').format(v));
       

        if (v >= 10000) {
              $('#topupButton').prop('disabled', false);
          } else {
              $('#topupButton').prop('disabled', true);
          }

      });

      $(".navbar-nav .nav-link").on("click", function(){
        const toggler = $(".navbar-toggler");
        if (toggler.is(":visible")) {
          $(".navbar-collapse").collapse('hide');
        }
      });

     

       $("#userBalance").hide();
        $("#balanceHide").show();

        $("#viewBalance").click(function(e) {
            e.preventDefault();
            $("#userBalance").toggle();
            $("#balanceHide").toggle();
            if ($("#userBalance").is(":visible")) {
                $("#viewBalance").text("Sembunyikan Saldo");
            } else {
                $("#viewBalance").text("Lihat Saldo");
            }
        });



      profile();

      balance();
    });

    
      function cekNominal(){
        const nominal = $('#nominalInput').val();
        if (nominal >= 10000) {
              $('#topupButton').prop('disabled', false);
          } else {
              $('#topupButton').prop('disabled', true);
          }
      }

     $("#topupButton").on("click", function(e){
        e.preventDefault();
        topup();
      });

      function profile() {
        const token = localStorage.getItem("token");
        if (!token) {
            alert("Sesi habis, silakan login ulang");
            window.location.href = "/auth/login";
            return;
        }

        $.ajax({
            url: "https://take-home-test-api.nutech-integrasi.com/profile",
            method: "GET",
            headers: {
                "Authorization": "Bearer " + token
            },
            success: function(res) {
                if (res.status === 0) {
                    $("#userName").text(res.data.first_name + " " + res.data.last_name);
                    $("#userEmail").text(res.data.email);
                    if(res.data.profile_image){
                        $("#profileImage").attr("src", res.data.profile_image);
                    }else {
                        $("#profileImage").attr("src", "https://img.icons8.com/3d-fluency/94/administrator.png");   
                    }
                } else {
                    localStorage.removeItem("token");
                    alert("Token invalid, silakan login lagi");
                    window.location.href = "/auth/login";
                }
            },
            error: function() {
                alert("Gagal mengambil profil, coba lagi");
            }
        });
    }


    
     function formatRupiah(angka){
        let reverse = angka.toString().split('').reverse().join('');
        let ribuan = reverse.match(/\d{1,3}/g);
        return 'Rp ' + ribuan.join('.').split('').reverse().join('');
    }

    function balance(){
        const token = localStorage.getItem("token");
        
        $.ajax({
            url: "https://take-home-test-api.nutech-integrasi.com/balance",
            method: "GET",
            headers: {
                "Authorization": "Bearer " + token
            },
            success: function(res) {
                if (res.status === 0) {
                // console.log(res.data.balance);

                    $("#userBalance").text(formatRupiah(res.data.balance));
                } 
            },
            error: function() {
                alert("Gagal mengambil saldo");
            }
        });
    }


    function topup(){
        const token = localStorage.getItem("token");
        if (!token) {
            alert("Sesi habis, silakan login ulang");
            window.location.href = "/auth/login";
            return;
        }

        $.ajax({
            url: "https://take-home-test-api.nutech-integrasi.com/topup",
            method: "POST",
            headers: {
                "Authorization": "Bearer " + token
            },
            data: JSON.stringify({
                top_up_amount: $("#nominalInput").val().replace(/\./g, '')
            }),
            contentType: "application/json",
            success: function(res) {
                if (res.status === 0) {
                    alert("Top Up berhasil: " + res.message);
                    balance(); // refresh saldo
                    $("#nominalInput").val('');
                    $('#topupButton').prop('disabled', true);
                } else {
                    alert("Gagal Top Up: " + res.message);
                }
            },
            error: function() {
                alert("Gagal melakukan Top Up, coba lagi");
            }
        });
    }

  </script>
</body>
</html>
