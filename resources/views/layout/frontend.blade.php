<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<title>UKS SKENSA | FrontEnd</title>

	<!-- Web icon -->
	<link href="{{ asset('frontend/logo_uks_asli.38a13a3b.png') }}" rel="icon">

	<!-- Fonts -->
	<link href="https://fonts.googleapis.com" rel="preconnect">
	<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

	<!-- Main CSS File -->
	<link href="{{ asset('frontend/uks.css') }}" rel="stylesheet">

  <style>
        .uks-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        .uks-description {
            background-color: #5B8720;
            color: white;
            padding: 1.5rem;  
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .uks-description h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }
        
        .uks-description p {
            font-size: 0.875rem;
        }
        
        .uks-feature-box {
            background-color: #f8f9fa;
            text-align: center;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .uks-feature-box:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .uks-feature-icon {
            color: #5B8720;
            font-size: 1.75rem;
            margin-bottom: 0.75rem;
        }
        
        .uks-feature-title {
            color: #5B8720;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .uks-feature-desc {
            color: #6c757d;
            font-size: 0.875rem;
        }
        
        @media (min-width: 768px) {
            .uks-features-container {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
            }
        }
        /* Style untuk form keluhan */
        .keluhan-container {
            max-width: 100%;
            margin: 0 auto;
        }
        
        .keluhan-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: #ffffff;
        }
        
        .keluhan-form {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .keluhan-form .form-control,
        .keluhan-form .form-select {
            font-size: 0.875rem;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }
        
        .keluhan-form .form-control:focus,
        .keluhan-form .form-select:focus {
            border-color: #5B8720;
            box-shadow: 0 0 0 0.25rem rgba(91, 135, 32, 0.25);
        }
        
        .keluhan-form textarea {
            min-height: 100px;
            resize: vertical;
        }
  </style>

  <style>
		/* Spinner container */
		.spinner-container {
			position: fixed;
			top: 0;
			left: 0;
			width: 100vw;
			height: 100vh;
			display: flex;
			justify-content: center;
			align-items: center;
			background-color: #ffffff;
			z-index: 9999;
			visibility: hidden;
			opacity: 0;
			transition: opacity 0.3s ease;
		}

		.spinner-container.active {
			visibility: visible;
			opacity: 1;
		}

		/* Spinner element */
		.spinner {
			width: 50px;
			height: 50px;
			border: 6px solid #d9e9c2;
			border-top: 6px solid #5B8720;
			border-radius: 50%;
			animation: spin 1s linear infinite;
		}

		@keyframes spin {
			to {
				transform: rotate(360deg);
			}
		}
  </style>

	<!-- Bootstrap Icons CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

	<!-- SELECT 2 -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
	<!-- Or for RTL support -->

</head>

<body class="index-page">

	<!-- Spinner -->
	<div class="spinner-container" id="spinnerContainer">
		<div class="spinner"></div>
	</div>

	<header id="header" class="header sticky-top">

		<div class="topbar d-flex align-items-center">
			<div class="container d-flex justify-content-center justify-content-md-between">
				<div class="contact-info d-flex align-items-center">
					<i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">contact@smkn1denpasar.sch.id</a></i>
					<i class="bi bi-phone d-flex align-items-center ms-4"><span>(0362) 422401</span></i>
				</div>
				<div class="social-links d-none d-md-flex align-items-center">
					<a href="#" class="youtube"><i class="bi bi-youtube"></i></a>
					<a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
					<a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
				</div>
			</div>
		</div><!-- End Top Bar -->

		<div class="branding d-flex align-items-center">

			<div class="container position-relative d-flex align-items-center justify-content-between">
				<a href="/" class="logo d-flex align-items-center me-auto">
					<h1 class="sitename">SKENSA-UKS</h1>
				</a>

<nav id="navmenu" class="navmenu">
					<ul>
						<li><a href="{{ route('homepage') }}" class="{{ request()->routeIs('homepage') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('program') }}" class="{{ request()->routeIs('program') ? 'active' : '' }}">Program</a></li>
						<li><a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a></li>
            <li><a href="{{ url('/news') }}" class="{{ request()->is('news*') ? 'active' : '' }}">Berita</a></li>
						<li><a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a></li>
						<li><a href="{{ route('login') }}" class="cta-btn d-sm-block d-xl-none">Login</a></li>
					</ul>
					<i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
				</nav>
<a class="cta-btn d-none d-sm-block" href="{{ route('login') }}">Login</a>
			</div>
		</div>
	</header>
  
  
	<!--==================== MAIN ====================-->
        <main class="main">
            @yield('content')
        </main>
        
   <!--==================== FOOTER ====================-->     
<footer id="footer" class="footer light-background">
	<div class="container footer-top">
		<div class="row gy-4 d-flex justify-content-center align-items-center">
			<div class="col-lg-4 col-md-4 footer-about">
				<a href="{{ route('homepage') }}" class="logo d-flex align-items-center">
					<span class="sitename">SKENSA-UKS</span>
				</a>
				<div class="footer-links">
					<p style="text-align: justify;">SKENSA–UKS adalah sistem digital yang dirancang untuk mendata dan memantau kesehatan siswa di SMK Negeri 1 Denpasar. Melalui sistem ini, siswa dapat menginput keluhan kesehatan, dan admin sekolah dapat memberikan respon serta memantau kondisi secara berkelanjutan.</p>
				</div>
				<div class="social-links d-flex mt-4">
					<a href="#"><i class="bi bi-youtube"></i></a>
					<a href="#"><i class="bi bi-facebook"></i></a>
					<a href="#"><i class="bi bi-instagram"></i></a>
				</div>
			</div>

			<div class="col-lg-5 col-md-4 footer-links align-items-center">
			</div>


			<div class="col-lg-3 col-md-4 footer-links">
				<h3 class="mb-3"><b>KONTAK KAMI</b></h3>
				<h6 class="mb-0">
					<p>FOERDA 61 STUDENT</p>
				</h6>
				<p class="mb-1"><i class="bi bi-geo-alt" style="margin-right: 5px;"></i>Jl. Cokroaminoto No.84, Pemecutan Kaja, Kec. Denpasar Utara, Kota Denpasar, Bali 80116</p>
        <p class="mb-1"><i class="bi bi-telephone" style="margin-right: 5px;"></i>(0362) 422401</p>
        <p><i class="bi bi-envelope" style="margin-right: 5px;"></i>contact@smkn1denpasar.sch.id</p>

			</div>


		</div>
	</div>

	<div class="container copyright text-center mt-4">
		<p>© <span>Copyright</span> <strong class="px-1 sitename"><a href="https://rendra7-rpl.github.io/Ren-Portofolio/Portofolio.html?fbclid=PAZXh0bgNhZW0CMTEAAafGuDpnor28ShaZ0pHDAfPKp9U9t2d1lET5cIVoR-e3A6-PiNj42vhMDMIc1Q_aem_jxKd4O9dTt7CRYoZP7rwcg" target="_blank">Skensa UKS Team.</a></strong> <span>All Rights Reserved.</span></p>
		<div class="credits">
		</div>
	</div>

</footer>


<script src="{{ asset('frontend/uks.js') }}"></script>

<!-- SELECT 2 -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.0/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const spinner = document.getElementById('spinnerContainer');
    const welcomeDiv = document.querySelector('.welcome');

    function showSpinner() {
      spinner.classList.add('active');
    }

    function hideSpinner() {
      spinner.classList.remove('active');
    }

    // Show spinner on page unload
    window.addEventListener('beforeunload', function() {
      showSpinner();
    });

    // Show spinner on link clicks
    document.querySelectorAll('a').forEach(function(link) {
      link.addEventListener('click', function(event) {
        // Ignore if link has target _blank or external link
        if (link.target === '_blank' || link.href.startsWith('mailto:') || link.href.startsWith('tel:') || link.href.startsWith('#')) {
          return;
        }
        showSpinner();
      });
    });

    // Show spinner on form submit and disable submit button
    document.querySelectorAll('form').forEach(function(form) {
      form.addEventListener('submit', function(event) {
        showSpinner();
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerText = 'Loading...';
        }
      });
    });

    // Hide spinner on page load
    hideSpinner();

    // Add animate.css classes to welcome div on page load for refresh animation
    if (welcomeDiv) {
      welcomeDiv.classList.add('animate__animated', 'animate__fadeInDown');
    }

    // Show SweetAlert on successful form submission (check session flash message)
    @if(session('success'))
      Swal.fire({
        icon: 'success',
        title: 'Terima kasih',
        text: '{{ session('success') }}',
        confirmButtonText: 'OK'
      });
    @endif
  });
</script>

</body>
</html>
