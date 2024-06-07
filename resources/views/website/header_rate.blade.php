<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="An online school management system that address every school challenge gives you power to improve academic performance,connect with parents, boost revenue collection | Dar es Salaam, Tanzania">
    <meta name="author" content="Ansonika">
    <title>ShuleSoft Rating and Review</title>

    <!-- Favicons-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{url('template/assets/img/backgrounds/apple-touch-icon.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{url('template/assets/img/backgrounds/favicon-32x32.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{url('template/assets/img/backgrounds/favicon-16x16.png')}}">

    <!-- GOOGLE WEB FONT -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="{{ asset('public/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('public/css/vendors.css') }}" rel="stylesheet">

    <!-- YOUR CUSTOM CSS -->
    <link href="{{ asset('public/css/custom.css') }}" rel="stylesheet">
</head>

<body>

    <div id="page">

        <header class="header_in is_fixed menu_fixed">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-12">
                        <div id="logo">
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('public/css/img/shulesoft-logo.png') }}" width="150"
                                    height="45" alt="" class="logo_sticky">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-9 col-12">
                        <ul id="top_menu">
                            <li><a href="{{ url('join-now') }}" class="btn_top">Join ShuleSoft(Only Schools)</a></li>
                        </ul>
                        <!-- /top_menu -->
                        <a href="#menu" class="btn_mobile">
                            <div class="hamburger hamburger--spin" id="hamburger">
                                <div class="hamburger-box">
                                    <div class="hamburger-inner"></div>
                                </div>
                            </div>
                        </a>
                        <nav id="menu" class="main-menu">
                            <ul>
                                <li><span><a href="{{ url('modules') }}">Features</a></span></li>
                                <li><span><a href="#0">Resources</a></span>
                                    <ul>
                                        <li><a href="https://blog.shulesoft.africa">Blog</a></li>
                                        <li><a href="https://forum.shulesoft.africa">Community</a></li>
                                        <li><a href="{{ url('events') }}">Events</a></li>
                                        <li><a href="{{ url('parent_app') }}">Parent Experience App</a></li>
                                        <li><a href="{{ url('partners') }}">Partners</a></li>
                                        <li><a href="{{ url('faq') }}">FAQ</a></li>
                                    </ul>
                                </li>
                                <li><span><a href="{{ url('associates') }}">Partner</a></span></li>
                                <li><span><a href="#0">Company</a></span>
                                    <ul>
                                        <li><a href="{{ url('press') }}">Press</a></li>
                                        <li><a href="http://bit.do/shulesoft_career">Career</a></li>
                                        <li><a href="{{ url('contact-us') }}">Contact</a></li>
                                        <li><a href="{{ url('privacy') }}">Privacy</a></li>
                                    </ul>
                                </li>
                                <li><span><a href="{{ url('contact-us') }}">Contact</a></span></li>
                                <li class="d-block d-sm-none"><span><a href="{{ url('join-now') }}" class="btn_top">Join
                                            ShuleSoft (Only
                                            Schools)</a></span></li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <!-- /row -->
            </div>
            <!-- /container -->
        </header>
        <!-- /header -->
