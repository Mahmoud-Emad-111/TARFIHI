 <!-- fontawesome css link -->
 <link rel="stylesheet" href="{{ asset('frontend/css/fontawesome-all.min.css') }}">
 <!-- bootstrap css link -->
 <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
 <!-- favicon -->
 <link rel="shortcut icon" href="{{ get_fav($basic_settings) }}" type="image/x-icon">
 <!-- swipper css link -->
 <link rel="stylesheet" href="{{ asset('frontend/css/swiper.min.css') }}">
 <!-- lightcase css links -->
 <link rel="stylesheet" href="{{ asset('frontend/css/lightcase.css') }}">
 <!-- odometer css link -->
 <link rel="stylesheet" href="{{ asset('frontend/css/odometer.css') }}">
 <!-- line-awesome-icon css -->
 <link rel="stylesheet" href="{{ asset('frontend/css/line-awesome.min.css') }}">
 <!-- animate.css -->
 <link rel="stylesheet" href="{{ asset('frontend/css/animate.css') }}">
<!-- Popup  -->
<link rel="stylesheet" href="{{ asset('backend/library/popup/magnific-popup.css') }}">
 <!-- nice select css -->
 <link rel="stylesheet" href="{{ asset('frontend/css/nice-select.css') }}">
<!-- Select 2 CSS -->
<link rel="stylesheet" href="{{ asset('frontend/css/select2.css') }}">
 <!-- main style css link -->
 <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
 <link rel="stylesheet" href="https://appdevs.cloud/cdn/fileholder/v1.0/css/fileholder-style.css" type="text/css">


 @php
    $base_color = @$basic_settings->base_color ?? '#0489BC';
    $secondary_color = @$basic_settings->secondary_color ?? '#222222';
@endphp

<style>
 :root {
     --primary-color: {{ $base_color }};
     --secondary-color: {{ $secondary_color }};
 }


</style>
