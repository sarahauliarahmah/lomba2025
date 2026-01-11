 <!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- title -->
	<title>Koye Parcel</title>

<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/all.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/owl.carousel.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/magnific-popup.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/animate.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/meanmenu.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/responsive.css') ?>">

</head>
<body>
	
	<!--PreLoader-->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->
	
	<!-- header -->
	<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="<?= base_url('/') ?>">
								<img src="<?= base_url('assets/img/logo.png') ?>" alt="logo">
							</a>
						</div>
						<!-- logo -->

						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								<li class="current-list-item"><a href="<?= base_url('/') ?>">Home</a></li>
								<li><a href="<?= base_url('/about') ?>">Tentang</a></li>
								<li><a href="https://wa.link/96cpkl">Kontak</a></li>

								<?php if (session()->get('login_user')) : ?>
									<li>
										<a href="#"><i class="fas fa-user"></i> Akun Saya</a>
										<ul class="sub-menu">
											<li class="text-center p-3">
												<img src="<?= base_url('assets/img/avaters/avatar1.png') ?>" alt="User" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover;">
												<h6 class="mb-0 text-dark"><?= session()->get('nama') ?></h6>
												<small class="text-muted d-block mb-2"><?= session()->get('email') ?></small>
											</li>
											<hr class="my-1">
											<li><a href="#">Ganti Email</a></li>
											<li><a href="#">Ganti Password</a></li>
											<li><a href="<?= base_url('/logout_user') ?>" class="text-danger">Keluar</a></li>
										</ul>
									</li>
								<?php else : ?>
									<li><a href="<?= base_url('/login_user') ?>">Login</a></li>
								<?php endif; ?>

								<li>
									<div class="header-icons">
										<a class="shopping-cart" href="<?= base_url('user/cart') ?>"><i class="fas fa-shopping-cart"></i></a>
										<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
									</div>
								</li>
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						<!-- menu end -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end header -->
	
	<!-- search area -->
	<div class="search-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<span class="close-btn"><i class="fas fa-window-close"></i></span>
					<div class="search-bar">
						<div class="search-bar-tablecell">
							<h3>Search For:</h3>
							<input type="text" placeholder="Keywords">
							<button type="submit">Search <i class="fas fa-search"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end search area -->

	<!-- home page slider -->
	<div class="homepage-slider">
		<!-- single home slider -->
		<div class="single-homepage-slider homepage-bg-1">
			<div class="container">
				<div class="row">
					<div class="col-md-12 col-lg-7 offset-lg-1 offset-xl-0">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle">Rayakan Momen Spesial Bersama Koye Parcel</p>
								<h1>Solusi Hampers Cantik dengan Harga Termurah di Medan</h1>
								<div class="hero-btns">
									<!-- <a href="<?= base_url('/login') ?>" class="boxed-btn">Login | Register</a> -->
									<a href="https://wa.link/96cpkl" class="bordered-btn">Whatsapp</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- single home slider -->
		<div class="single-homepage-slider homepage-bg-2">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 offset-lg-1 text-center">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle">Gratis Ongkir Keseluruhan Medan</p>
								<h1>100% Gratis Tanpa Minimal Pembelian</h1>
								<div class="hero-btns">
									<!-- <a href="<?= base_url('/login') ?>" class="boxed-btn">Login | Register</a> -->
									<a href="https://wa.link/96cpkl" class="bordered-btn">Whatsapp</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- single home slider -->
		<div class="single-homepage-slider homepage-bg-3">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 offset-lg-1 text-right">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle">Ada Harga Spesial</p>
								<h1>Dapatkan Diskon Khusus Bulan Ramadhan</h1>
								<div class="hero-btns">
									<!-- <a href="<?= base_url('/login') ?>" class="boxed-btn">Login | Register</a> -->
									<a href="https://wa.link/96cpkl" class="bordered-btn">Whatsapp</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end home page slider -->

    <!-- content-->
        <?= $this->renderSection('content') ?>
    <!-- end content-->

     <!-- footer -->
	<div class="footer-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<div class="footer-box about-widget">
						<h2 class="widget-title">Tentang Kami</h2>
						<p>Koye Parcel adalah UMKM spesialis hampers dan parcel premium untuk berbagai momen spesial seperti Lebaran, Natal, Imlek, dan acara kustom lainnya. Kami menghadirkan pilihan parcel jajanan hingga pecah belah dengan desain modern dan pelayanan terbaik, termasuk Gratis Ongkir untuk wilayah Kota Medan. Sampaikan kebahagiaan Anda melalui sentuhan tangan kami.</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box get-in-touch">
						<h2 class="widget-title">Hubungi Kami</h2>
						<ul>
							<li>Jl. Rahmadsyah No.321, Kota Matsum I, Kec. Medan Area, Kota Medan, Sumatera Utara 20211</li>
							<li>+62 853-7004-0900</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box pages">
						<h2 class="widget-title">Halaman</h2>
						<ul>
							<li><a href="<?= base_url('/') ?>">Home</a></li>
							<li><a href="<?= base_url('/about') ?>">Tentang</a></li>
							<li><a href="<?= base_url('/login') ?>">Login atau Register</a></li>
							<li><a href="https://wa.link/96cpkl">Kontak</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end footer -->
	
	<!-- copyright -->
	<div class="copyright">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-12">
					<p>Copyrights &copy; 2025 - <a href="https://www.instagram.com/srhlrhmh_/">Sarah Aulia Rahmah</a>,  All Rights Reserved.<br>
						Partner with - <a href="https://www.instagram.com/t.haqqi_5/">Thoriq Haqqi Adha</a>
					</p>
				</div>
				<div class="col-lg-6 text-right col-md-12">
					<div class="social-icons">
						<ul>
							<li><a href="https://wa.link/96cpkl" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
							<li><a href="https://www.instagram.com/parcelmedan_koye/" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end copyright -->
	
	<!-- jquery -->
<script src="<?= base_url('assets/js/jquery-1.11.3.min.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.countdown.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.isotope-3.0.6.min.js') ?>"></script>
<script src="<?= base_url('assets/js/waypoints.js') ?>"></script>
<script src="<?= base_url('assets/js/owl.carousel.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.magnific-popup.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.meanmenu.min.js') ?>"></script>
<script src="<?= base_url('assets/js/sticker.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>