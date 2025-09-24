<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SIMS PPOB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .balance-card {
      background-image: url("<?php echo base_url('assets/Background Saldo.png')?>");
      background-size: cover;
      background-repeat: no-repeat;
      color: white;
      border-radius: 1rem;
    }
    .service-icon {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 0.5rem auto;
    }
    .promo-section {
      display: flex;
      gap: 1rem;
      overflow-x: auto;
      padding-bottom: 1rem;
    }
    .promo-section img {
      flex: 0 0 auto;
      width: 280px;
      border-radius: 12px;
    }
    .promo-section::-webkit-scrollbar {
      height: 6px;
    }
    .promo-section::-webkit-scrollbar-thumb {
      background: #ccc;
      border-radius: 10px;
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
  <!-- Navbar -->
 <!-- Navbar -->
  <?php include 'layout/header.php'; ?>

  <div class="container my-4">
    <!-- Profile + Saldo -->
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
          <input type="number" class="fw-bold mb-1" id="userBalanceReal" hidden></input>
          
          <a  class="text-white text-decoration-underline small" id="viewBalance">Lihat Saldo</a>
        </div>
      </div>
    </div>

    <!-- Services -->

    <div id="homepage">
        <div  class="row text-center mt-4 g-3 services-section"></div>
        <!-- Promo -->
        <h6 class="mt-5 mb-3">Temukan promo menarik</h6>
        <div class="promo-section"></div>
            <!-- Banner akan dimuat di sini -->
    </div>


    <div id="transaksi" class="mt-4">
          <div class="row">
            <div class=" col-md-12 col-lg-8  mb-4">
                <div class="mb-3">
                <label for="serviceCode" class="form-label">Pembayaran</label>
                <div id="jenisService"></div>
                <div class="input-group mt-3"  >
                  <input type="text" id="nominalTransaksi" class="form-control"  min="0" required  disabled>
                  <input type="number" id="nominalTransaksiReal" class="form-control"  min="0" required  hidden>
                      <input type="text" id="service_code" class="form-control"  min="0" required  hidden>

                   </div>
              </div>
                <!-- Submit -->
          <button type="button" class="btn btn-danger topup-btn w-100" id="bayarButton" onclick="bayar()">Bayar</button>
            </div>
          
           </div>
    </div>



  </div>

 
</body>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        $("#userBalance").hide();
        $("#balanceHide").show();
        $('#transaksi').hide();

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
        banner();
        services();
        balance();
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
                    $("#userBalance").text(formatRupiah(res.data.balance));
                    $("#userBalanceReal").val((res.data.balance));
                } 
            },
            error: function() {
                alert("Gagal mengambil saldo");
            }
        });
    }

    function banner(){
        const token = localStorage.getItem("token");
        
        $.ajax({
            url: "https://take-home-test-api.nutech-integrasi.com/banner",
            method: "GET",
            headers: {
                "Authorization": "Bearer " + token
            },
            success: function(res) {
                if (res.status === 0) {
                    res.data.forEach(banner => {
                        $(".promo-section").append(`
                            <img src="${banner.banner_image}" alt="Banner">
                        `);
                    });
                } 
            },
            error: function() {
                alert("Gagal mengambil banner");
            }
        });
    }





    function services(){
        const token = localStorage.getItem("token");
        
        $.ajax({
            url: "https://take-home-test-api.nutech-integrasi.com/services",
            method: "GET",
            headers: {
                "Authorization": "Bearer " + token
            },
            success: function(res) {
                if (res.status === 0) {
                    res.data.forEach(service => {
                        $(".services-section").append(`
                            <div class="col-3 col-md-2" id="${service.service_code}" value="${service.service_tariff}"
                            onclick="transaksi('${service.service_icon}', '${service.service_name}',  '${service.service_code}', '${service.service_tariff}')"
                            >
                                <div class="service-icon">
                                    <img src="${service.service_icon}" alt="">
                                </div>
                                <small >${service.service_name}</small>
                            </div>
                        `);
                    });
                } 
            },
            error: function() {
                alert("Gagal mengambil layanan");
            }
        });
    }

    function transaksi(icon, name, code,tariff){
        $('#transaksi').show();
        $('#homepage').hide();



        $('#jenisService').html(`
                <div class="d-flex align-items-center">
                    <img src="${icon}" alt="Icon" style="width:40px; height:40px; margin-right:10px;">
                    <div>
                        <h6 class="mb-0">${name}</h6>
                    </div>
                </div>
        `);

        $('#nominalTransaksi').val(formatRupiah(tariff));
        $('#nominalTransaksiReal').val((tariff));
        $('#service_code').val((code));
        
    }

    function bayar(){
        const token = localStorage.getItem("token");
        const nominal = parseInt($('#nominalTransaksiReal').val());
        const saldo =parseInt( $('#userBalanceReal').val());


        if(saldo<nominal){
            alert('Saldo Kurang, Silahkan melakukan Top Up');
        }else{
            $.ajax({
                url: "https://take-home-test-api.nutech-integrasi.com/transaction",
                method: "POST",
                headers: {
                    "Authorization": "Bearer " + token
                },
                data: {
                    service_code: $("#service_code").val(),
                },
                success: function(res) {
                    if (res.status === 0) {
                        alert("berhasil");
                        balance();
                        $('#transaksi').hide();
                        $('#homepage').show();
                    } 
                },
                error: function() {
                    alert("Gagal mengambil layanan");
                }
            });
        }
    }
   
</script>
</html>
