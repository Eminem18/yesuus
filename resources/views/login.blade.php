<!DOCTYPE html>
<html lang="en">
<head>

  <base >
  <meta charset="utf-8">
  <meta name="theme-color" content="#316AFF">
  <meta name="robots" content="index, follow">
  <meta name="author" content="LayoutDrop">
  <meta name="format-detection" content="telephone=no">
  <meta name="keywords" content="">
  <meta name="description" content="">

  <meta property="og:url" content="../index.html">
  <meta property="og:site_name" content="">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:title" content="">
  <meta property="og:description" content="">
  <meta property="og:image" content="../preview.png">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:url" content="../index.html">
  <meta name="twitter:creator" content="@layoutdrop">
  <meta name="twitter:title" content="">
  <meta name="twitter:description" content="">

  <title>Login | YESUUS Employee Login </title>

  <meta name="viewport" content="width=device-width, initial-scale=1">


  <link rel="icon" type="image/png" href="../../..//assets/images/favicon.png">
  <link rel="apple-touch-icon" sizes="180x180" href="../../..//assets/images/apple-touch-icon.png">
 
  <link rel="preconnect" href="https://fonts.googleapis.com/">
  <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap" rel="stylesheet">

 
  <link rel="stylesheet" href="{{URL::asset('public/frontend/assets/libs/flaticon/css/all/all.css')}}" as="style">
  <link rel="stylesheet" href="{{URL::asset('public/frontend/assets/libs/lucide/lucide.css')}}" as="style">
  <link rel="stylesheet" href="{{URL::asset('public/frontend/assets/libs/fontawesome/css/all.min.css')}}" as="style">
  <link rel="stylesheet" href="{{URL::asset('public/frontend/assets/libs/simplebar/simplebar.css')}}" as="style">
  <link rel="stylesheet" href="{{URL::asset('public/frontend/assets/libs/node-waves/waves.css')}}" as="style">
  <link rel="stylesheet" href="{{URL::asset('public/frontend/assets/libs/bootstrap-select/css/bootstrap-select.min.css')}}" as="style">
  <link rel="stylesheet" href="{{URL::asset('public/frontend/assets/css/custom.css')}}" as="style">

  <link rel="stylesheet" href="{{URL::asset('public/frontend/assets/css/styles.css')}}" as="style">

  <script async src="https://www.googletagmanager.com/gtag/js?id=G-XWVQM68HHQ"></script>
  <script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'G-XWVQM68HHQ', {
			'cookie_flags': 'SameSite=None;Secure',
			'send_page_view': true
		});
	</script>

</head>

<body>
  <div class="page-layout">

    <div class="auth-cover-wrapper">
      <div class="row g-0">
        <div class="col-lg-6">
          <div class="auth-cover" style="background-image: url(../../..//assets/images/auth/auth-cover-bg.png);">
            <div class="clearfix">
              <img  src="{{URL::asset('public/frontend/assets/images/logo/yesuus_logo.png')}}" alt="" class="img-fluid cover-img ms-5">
            </div>
          </div>
        </div>
        <div class="col-lg-6 align-self-center">
          <div class="p-3 p-sm-5 maxw-450px m-auto">
            <div class="mb-4 text-center">
              <!-- <a href="http://../index.html" aria-label="Yesuus logo"> -->
                <img class="visible-light ayan-24" src="{{URL::asset('public/frontend/assets/images/logo/logo.png')}}" alt="Yesuus logo">
                 <img class="visible-light ayan-25" src="{{URL::asset('public/frontend/assets/images/logo/yesuus_text.png')}}"alt="Yesuus logo">
                
                <!-- <img class="visible-dark" src="http://../assets/images/logo-full-white.svg" alt="Yesuus logo"> -->
              <!-- </a> -->
            </div>
            <div class="text-center mb-5">
              <h5 class="mb-1">Welcome to Yesuus</h5>
              <p>Sign in to access your secure admin dashboard.</p>
            </div>
            <form method="post" id="adminLoginForm">
              @csrf
              <div class="mb-4">
                <label class="form-label" for="loginEmail">Email Address</label>
                <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email">
                <span id="email_error" style="color:red"></span>
              </div>
              <div class="mb-4">
                <label class="form-label" for="loginPassword">Password</label>
                <input type="password" class="form-control" id="password" placeholder="********" name="password"> 
                <span id="password_error" style="color:red"></span>
              </div>
              <div class="mb-4">
                <div class="d-flex justify-content-between">
                  <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe"> Remember Me </label>
                  </div>
                  <a href="javascript:void(0);">Forgot Password?</a>
                </div>
              </div>
              <div class="mb-3">
                <button type="submit" class="btn btn-primary waves-effect waves-light w-100">Login</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
  <script>
    var base_url = "{{url('/')}}";
</script>
  <script src="{{URL::asset('public/frontend/assets/libs/global/global.min.js')}}?v=>{{time()}}" ></script>
  <script src="{{URL::asset('public/frontend/assets/js/appSettings.js')}}?v=>{{time()}}"></script>
  <script src="{{URL::asset('public/frontend/assets/js/main.js')}}?v=>{{time()}}"></script>
  <script src="{{ URL::asset('public/frontend/assets/js/login.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
</body>
</html>