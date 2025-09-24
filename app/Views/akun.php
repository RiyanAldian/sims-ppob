<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Akun - SIMS PPOB</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fff;
    }
    .profile-pic {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #f5f5f5;
    }
    .profile-wrapper {
      text-align: center;
      margin-top: 60px;
      margin-bottom: 30px;
      position: relative;
    }
    .edit-icon {
      position: absolute;
      bottom: 10px;
      right: 50%;
      transform: translateX(60px);
      background: #fff;
      border-radius: 50%;
      padding: 10px;
      border: 1px solid #ddd;
      cursor: pointer;
      margin-bottom: 30px;
    }
    .btn-danger {
      background-color: #F44336;
      border: none;
    }
    .btn-danger:hover {
      background-color: #d32f2f;
    }

  .btn-white-outline {
    background-color: #fff;
    border: 1px solid #ddd;
    color: #e53935;
    font-weight: 500;
  }
  .btn-white-outline:hover {
    background-color: #f8f8f8;
    border-color: #ccc;
    color: #c62828;
  }

    
  </style>
</head>
<body>

<!-- Navbar -->
<?php include 'layout/header.php'; ?>

<!-- Konten -->
<div class="container">
  <div class="profile-wrapper">
    <img id="profileImagePrev"  alt="Avatar" class="profile-pic">
    <div class="edit-icon" id="editPhoto"><i class="bi bi-pencil"></i></div>
    
    
    <h4 class="fw-bold mt-3">

      <span id="userName">...</span>
      
    </h4>
  </div>

  <!-- Form -->
  <form class="mx-auto" style="max-width:500px;">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" class="form-control" id="userEmail" readonly>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Depan</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
        <input type="text" class="form-control" id="firstName" readonly>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Belakang</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
        <input type="text" class="form-control" id="lastName" readonly>
      </div>
    </div>

      <div class="mb-3">
      <button  type="button" class="btn btn-danger w-100" id="editProfile">Edit</button>
     
    </div>
    
     <div class="mb-3">
       <button type="button" onclick="logout()" class="btn btn-outline-danger w-100" id="logout">
          Log Out
        </button>
    </div>

   

    <button  onclick="simpanProfile()" class="btn btn-danger w-100" id="saveProfile">Simpan</button>
  </form>
</div>

<!-- Bootstrap Bundle + jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function(){
      const token = localStorage.getItem("token");
    if (!token) {
        alert("Sesi habis, silakan login ulang");
        window.location.href = "/auth/login";
        return;
    }

    function ambilDataProfil() {
        $.ajax({
          url: "https://take-home-test-api.nutech-integrasi.com/profile",
          method: "GET",
          headers: {
              "Authorization": "Bearer " + token
          },
          success: function(res) {
              if (res.status === 0) {
                  $("#userName").text(res.data.first_name + " " + res.data.last_name);
                  $("#userEmail").val(res.data.email);
                  $("#firstName").val(res.data.first_name);
                  $("#lastName").val(res.data.last_name);
                  if (res.data.profile_image) {
                      $("#profileImagePrev").attr("src", res.data.profile_image);
                  }else {
                      $("#profileImagePrev").attr("src", "https://img.icons8.com/3d-fluency/94/administrator-male.png");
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
    ambilDataProfil();


    $("#saveProfile").hide();
    // Tombol Edit
     $("#editProfile").click(function(e){
        $("#firstName, #lastName").prop("readonly", false).focus();
        $("#editProfile").hide();
        $("#logout").hide();
        $("#saveProfile").show();
    });

    // Tombol Simpan
    $("#saveProfile").click(function(e){
        $("#firstName, #lastName").prop("readonly", true);
        $("#editProfile").show();
        $("#logout").show();
        $("#saveProfile").hide();
        simpanProfile();

    });


    function  simpanProfile(){
      // Simpan data profil ke server
      const token = localStorage.getItem("token");
      if (!token) {
          alert("Sesi habis, silakan login ulang");
          window.location.href = "/auth/login";
          return;
      }

      $.ajax({
          url: "https://take-home-test-api.nutech-integrasi.com/profile/update",
          method: "PUT",
          headers: {
              "Authorization": "Bearer " + token
          },
          data: {
              first_name: $("#firstName").val(),
              last_name: $("#lastName").val()
          },
          success: function(res) {
              if (res.status === 0) {
                  alert("Data profil berhasil disimpan!");
                  ambilDataProfil();
              } else {
                  alert("Gagal menyimpan data profil");
              }
          },
          error: function() {
              alert("Gagal menyimpan data profil");
          }
      });
    }


      function updateImage() {
        const token = localStorage.getItem("token");
        if (!token) {
          alert("Sesi habis, silakan login ulang");
          window.location.href = "/auth/login";
          return;
        }

        const file = $("#profileImage")[0].files[0];
        if (!file) {
          alert("Pilih gambar terlebih dahulu!");
          return;
        }

        let formData = new FormData();
        formData.append("file", file);

        $.ajax({
          url: "https://take-home-test-api.nutech-integrasi.com/profile/image",
          method: "PUT",
          headers: {
            "Authorization": "Bearer " + token
          },
          data: formData,
          processData: false,
          contentType: false,
          success: function (res) {
            if (res.status === 0) {
              alert("Foto profil berhasil diupdate!");
              ambilDataProfil();
            } else {
              alert("Gagal update foto: " + res.message);
            }
          },
          error: function () {
            alert("Gagal mengupload foto");
          }
        });
        }
  $("#editPhoto").click(function() {
    let fileInput = $('<input type="file" id="profileImage" accept="image/*" style="display:none;">');
    $("body").append(fileInput);
    fileInput.click();
  });
  $(document).on("change", "#profileImage", function() {
    updateImage();
    $(this).remove(); // hapus input setelah upload
  });
  });
  
 $(document).on("click", "#logout", function(e) {
    e.preventDefault(); // cegah form submit
    if (confirm("Apakah Anda yakin ingin logout?")) {
        localStorage.removeItem("token");
        window.location.href = "/auth/login";
    }
});
</script>

<script>

</script>

</body>
</html>
