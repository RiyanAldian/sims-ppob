<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIMS PPOB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm" style="z-index: 2000;">
    <div class="container">
         <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo base_url('/home')?>">
        <img src="<?php echo base_url('assets/logo.png')?>" alt="Logo" width="24" class="me-2">
        SIMS PPOB
      </a>

      <!-- toggler -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- collapse menu -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link " aria-current="page" href="<?php echo base_url('topup')?>">Top Up</a>
          </li>
          <li class="nav-item">
            <a class="nav-link " href="<?php echo base_url('transaksi')?>">Transaction</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo base_url('akun')?>">Akun</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>