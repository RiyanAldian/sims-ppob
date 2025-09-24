<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Transaksi - SIMS PPOB</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fff;
    }
      .balance-card {
      background-image: url("<?php echo base_url('assets/Background Saldo.png')?>");
      background-size: cover;
      background-repeat: no-repeat;
      color: white;
      border-radius: 1rem;
    }
    .saldo-card {
      background: #F44336;
      color: #fff;
      border-radius: 12px;
      padding: 20px;
      min-height: 120px;
    }
    .saldo-card small {
      font-size: 14px;
    }
    .saldo-card .nominal {
      font-size: 24px;
      font-weight: bold;
    }
    .transaksi-item {
      border: 1px solid #eee;
      border-radius: 8px;
      padding: 12px 16px;
      margin-bottom: 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .transaksi-item small {
      display: block;
      color: #aaa;
    }
    .transaksi-item .text-success {
      font-weight: bold;
    }
    .transaksi-item .text-danger {
      font-weight: bold;
    }
    .show-more {
      text-align: center;
      margin-top: 15px;
    }

    .show-less {
      text-align: center;
      margin-top: 15px;
    }
    .navbar {
      background-color: #fff;
      border-bottom: 1px solid #eee;
    }
    .navbar-brand {
      font-weight: bold;
      display: flex;
      align-items: center;
    }
    .navbar-brand img {
      height: 24px;
      margin-right: 8px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<?php include 'layout/header.php'; ?>

<!-- Konten -->
<div class="container" style="margin-top:20px;">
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

  <h5 class="fw-bold mb-3">Semua Transaksi</h5>

  <!-- Transaksi List -->
  <div id="transaction-list">
  </div>


  <div class="show-more">
    <a href="#" class="text-danger fw-bold" id="showMoreTransactions">Show more</a>
  </div>

</div>

<!-- Bootstrap Bundle + jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Contoh interaksi: klik Show More
  $(document).ready(function(){

        $("#showLessTransactions").hide();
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
        transactionHistory();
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

    function formatRupiahDot(angka){
        let reverse = angka.toString().split('').reverse().join('');
        let ribuan = reverse.match(/\d{1,3}/g);
        return 'Rp.' + ribuan.join('.').split('').reverse().join('');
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


    function transactionHistory(offset = 0, limit = 5){
        const token = localStorage.getItem("token");
        if (!token) {
            alert("Sesi habis, silakan login ulang");
            window.location.href = "/auth/login";
            return;
        }

        $.ajax({
            url: "https://take-home-test-api.nutech-integrasi.com/transaction/history?limit="+limit+"&offset="+offset,
            method: "GET",
            headers: {
                "Authorization": "Bearer " + token
            },
            success: function(res) {
                if (res.status === 0) {
                    // Tampilkan daftar transaksi
                    const transactions = res.data.records;                    transactions.forEach(function(tx) {
                        const time = tx.created_on?.length === 5 ? tx.time + ":00" : (tx.created_on || "");

                        tx.date = new Date(tx.created_on).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
                        tx.time = new Date(tx.created_on).toLocaleTimeString  ('id-ID', { hour: '2-digit', minute: '2-digit' });
                        

                        var txElement ="";
                        console.log(tx);
                        if(tx.transaction_type === "TOPUP"){
                            txElement =`
                            <div class="transaksi-item">
                                <div>
                                    <div class="text-success">+ ${formatRupiahDot(tx.total_amount)}</div>
                                    <small>${tx.date} • ${tx.time} WIB</small>
                                </div>
                                <div>${tx.description}</div>
                            </div>
                        `;
                        } else if(tx.transaction_type === "PAYMENT"){
                             txElement = `
                            <div class="transaksi-item">
                                <div>
                                    <div class="text-danger">- ${formatRupiahDot(tx.total_amount)}</div>
                                    <small>${tx.date} • ${tx.time} WIB</small>
                                </div>
                                <div>${tx.description}</div>
                            </div>
                        `;
                        }

                        
                        $("#transaction-list").append(txElement);
                    });
                } else {
                    alert("Gagal mengambil transaksi");
                }
            },
            error: function() {
                alert("Gagal mengambil transaksi");
            }
        });
    }
    let currentLimit = 5;
    $('#showMoreTransactions').on('click', function(e) {
        e.preventDefault();
        $("#transaction-list").html("");
        currentLimit += 5;
        transactionHistory(0, currentLimit);
    });

   
</script>
</body>
</html>
