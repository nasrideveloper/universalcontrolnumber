<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content=" An online school management system that address every school challenge gives you power to improve academic performance,connect with parents, boost revenue collection | Dar es Salaam, Tanzania">
        <meta name="author" content="ShuleSoft Limited | ShuleSoft School Management System">
        <meta name="theme-color" content="#ed3bga">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="google-site-verification" content="jGPlTAvM4q5v8mVtcQzIv2XDXfsGJ4cSN1ogC_YYt30" />
        <title> ShuleSoft School Management System</title>

        <!-- Favicon -->
        <link rel="apple-touch-icon" sizes="180x180" href="{{url('template/assets/img/backgrounds/apple-touch-icon.png')}}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{url('template/assets/img/backgrounds/favicon-32x32.png')}}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{url('template/assets/img/backgrounds/favicon-16x16.png')}}">
        <link rel="manifest" href="{{url('template/assets/img/backgrounds/site.webmanifest')}}">

        <link href="{{url('images/shulesoft_logo.png')}}" rel="icon">
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"
            integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
        crossorigin="anonymous"></script>
        <script src="https://code.jquery.com/jquery-2.x-git.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js" integrity="sha512-gY25nC63ddE0LcLPhxUJGFxa2GoIyA5FLym4UJqHDEMHjp8RET6Zn/SHo1sltt3WuVtqfyxECP38/daUc/WVEA==" crossorigin="anonymous"></script>
         <!-- Core -->
   
    <script src="{{url('template/assets/vendor/popper/popper.min.js')}}"></script>
    <script src="{{url('template/assets/vendor/bootstrap/bootstrap.min.js')}}"></script>
    <script src="{{url('template/assets/vendor/sticky-kit/sticky-kit.min.js')}}"></script>
   <!-- Page plugins -->
   <script src="{{url('template/assets/vendor/typed/typed.min.js')}}"></script>

    <!-- Page plugins -->
    <script src="{{url('template/assets/vendor/swiper/js/swiper.min.js')}}"></script>
    <script src="{{url('template/assets/vendor/viewportchecker/viewportchecker.min.js')}}"></script>
    <script src="{{url('template/assets/vendor/count-to/count-to.min.js')}}" type="text/javascript"></script>


    <!-- Theme JS -->
    <script src="{{url('template/assets/js/theme.min.js')}}"></script>
        
        
        
        
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800" rel="stylesheet">

        <!-- Icons -->
        <link rel="stylesheet" href="{{url('template/assets/vendor/fontawesome-pro/css/all.min.css')}}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.5.5/css/simple-line-icons.css" integrity="sha512-9Tu/Gu0+bXW+oGrTGJOeNz2RG4MaF52FznXCciXFrXehFTLF6phJnJFNVOU2mmj9FWIXk9ap0H1ocygu1ZTRqg==" crossorigin="anonymous" />
        <!-- Page plugins -->

        <link type="text/css" href="{{url('template/assets/vendor/fancybox/css/jquery.fancybox.min.css')}}" defer rel="stylesheet">
        <link rel="stylesheet" href="{{url('template/assets/vendor/animate/animate.min.css')}}" async>
        <link type="text/css" href="{{url('template/assets/vendor/swiper/css/swiper.min.css')}}" async rel="stylesheet">
        <link type="text/css" href="{{url('template/assets/vendor/highlight/css/highlight.min.css')}}" async rel="stylesheet">
        <link type="text/css" href="{{url('template/assets/vendor/highlight/css/styles/atom-one-dark.css')}}" async rel="stylesheet">



        <!-- Theme CSS -->
        <link type="text/css" href="{{url('template/assets/css/theme.min.css')}}" rel="stylesheet" async>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.css" integrity="sha512-OTcub78R3msOCtY3Tc6FzeDJ8N9qvQn1Ph49ou13xgA9VsH9+LRxoFU6EqLhW4+PKRfU+/HReXmSZXHEkpYoOA==" crossorigin="anonymous" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />
       
        <link type="text/css" href="{{url('template/assets/css/style.css')}}" rel="stylesheet" async>
     
                  
   
       
        <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        </script>
    </head>

    <body>


        <header class="header-transparent" id="header-main">
            <!-- Navbar -->
         

            <nav class="navbar navbar-main navbar-expand-lg navbar-fixed-top navbar-transparent navbar-dark bg-gradient-primary" id="navbar-main">

                <div class="container">
                    <a class="navbar-brand mr-lg-5" href="{{url('')}}">
                        <img alt="School Management System" src="{{url('template/assets/img/brand/white.png')}}" style="height: 50px;">
                    </a>

                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-main-collapse" aria-controls="navbar-main-collapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbar-main-collapse">
                    
             
                        <ul class="navbar-nav align-items-lg-center ml-lg-auto">
                           
                           
                             <li class="nav-item">
                                <a href="modules" class="nav-link">Features</a>
                            </li>
                            <li class="nav-item dropdown dropdown-animate" data-toggle="hover">
                        <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Resources<i class="fas fa-caret-down px-2" ></i></a>
                        <div class="dropdown-menu dropdown-menu-single dropdown-menu-arrow mt-1">
                         
                            <a href="https://blog.shulesoft.africa" class="dropdown-item"><i class="fa fa-file-edit" style="color:#1cbfa2;"></i>Blog</a>
                          
                            <a href="https://forum.shulesoft.africa" class="dropdown-item"><i class="fa fa-users" style="color:#1cbfa2;"></i>Community</a>
                            <a href="{{ url('events') }}" class="dropdown-item"><i class="fa fa-tv" style="color:#1cbfa2;"></i>Events</a>
                            <a href="{{url('parent_app')}}" class="dropdown-item"><i class="fab fa-android" style="color:#1cbfa2;"></i>Parent Experience App</a>
                    
                            <a href="partners" class="dropdown-item"><i class="fa fa-handshake-alt" style="color:#1cbfa2;"></i>Partners</a>
                            <a href="{{url('faq')}}" class="dropdown-item"><i class="fa fa-question-circle" style="color:#1cbfa2;"></i>FAQ</a>

                            
                    </li>
                            <li class="nav-item">
                                <a href="associates" class="nav-link">Partner</a>
                            </li>
                            
                            <li>
                            <li class="nav-item dropdown dropdown-animate" data-toggle="hover">
                            <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Company<i class="fas fa-caret-down px-2" ></i></a>
                        <div class="dropdown-menu dropdown-menu-single dropdown-menu-arrow mt-1">
                            <!-- <a href="#" class="dropdown-item"><i class="fa fa-exclamation-circle" style="color:#1cbfa2;"></i>About Us</a> -->
                            <!-- y -->
                            <a href="{{url('press')}}" class="dropdown-item"><i class="fa fa-newspaper" style="color:#1cbfa2;"></i>Press</a>
                            <a href="http://bit.do/shulesoft_career" class="dropdown-item"><i class="fa fa-chart-line" style="color:#1cbfa2;"></i>Career</a>
                            <a href="{{url('contact-us')}}" class="dropdown-item"><i class="fa fa-envelope" style="color:#1cbfa2;"></i>Contact</a>
                            <a href="{{url('privacy')}}" class="dropdown-item"><i class="fa fa-lock" style="color:#1cbfa2;"></i>Privacy</a>
                        </div>
                            
                    </li>

                            </li>
                            <li class="nav-item">
                            <a href="{{url('contact-us')}}" class="nav-link">Contact</a>
                            </li>
                            <li class="nav-item">
                                <a href="join-now" class="btn btn-sm btn-outline-white ">Join ShuleSoft (only Schools)</a>
                            </li>

                        </ul>

                    </div>
                </div>
            </nav>

        </header>
