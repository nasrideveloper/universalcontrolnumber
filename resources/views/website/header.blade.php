<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="An online school management system in Dar es Salaam, Tanzania">
        <meta name="author" content="INETS Company Limited | ShuleSoft School Management System">
        <meta name="theme-color" content="#ed3bga">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="google-site-verification" content="jGPlTAvM4q5v8mVtcQzIv2XDXfsGJ4cSN1ogC_YYt30" />
        <title>ShuleSoft School Management System</title>

        <!-- Favicon -->
        <link href="{{url('images/shulesoft_logo.png')}}" rel="icon">
        <script
            src="https://code.jquery.com/jquery-3.4.1.min.js"
            integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
        crossorigin="anonymous"></script>
        <script src="https://code.jquery.com/jquery-2.x-git.min.js"></script>
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800" rel="stylesheet">

        <!-- Icons -->
        <link rel="stylesheet" href="{{url('template/assets/vendor/fontawesome-pro/css/all.min.css')}}">

        <!-- Page plugins -->

        <link type="text/css" href="{{url('template/assets/vendor/fancybox/css/jquery.fancybox.min.css')}}" defer rel="stylesheet">
        <link rel="stylesheet" href="{{url('template/assets/vendor/animate/animate.min.css')}}" async>
        <link type="text/css" href="{{url('template/assets/vendor/highlight/css/highlight.min.css')}}" async rel="stylesheet">
        <link type="text/css" href="{{url('template/assets/vendor/highlight/css/styles/atom-one-dark.css')}}" async rel="stylesheet">



        <!-- Theme CSS -->
        <link type="text/css" href="{{url('template/assets/css/theme.min.css')}}" rel="stylesheet" async>
       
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

            <!-- Search -->
            <div id="search-main" class="navbar-search">
                <div class="container">
                    <!-- Search form -->
                    <form class="navbar-search-form" role="form">
                        <div class="form-group">
                            <div class="input-group input-group-transparent">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="far fa-search"></i></span>
                                </div>
                                <input type="text" class="form-control" placeholder="Type and hit enter ...">
                            </div>
                        </div>
                    </form>
                    <div class="navbar-search-suggestions">
                        <h6>Search Suggestions</h6>
                        <div class="row">
                            <div class="col-sm-6">
                                <ul class="list-unstyled mb-0">
                                    <li>
                                        <a class="list-link" href="#">
                                            <i class="far fa-search"></i>
                                            <span>support</span> in Exam reports
                                        </a>
                                    </li>
                                    <li>
                                        <a class="list-link" href="#">
                                            <i class="far fa-search"></i>
                                            <span>marking</span> in Student marks
                                        </a>
                                    </li>
                                    <li>
                                        <a class="list-link" href="#">
                                            <i class="far fa-search"></i>
                                            <span>make payment</span> in Parents
                                        </a>
                                    </li>
                                    <li>
                                        <a class="list-link" href="#">
                                            <i class="far fa-search"></i>
                                            <span>creating invoices</span> in Accounts
                                        </a>
                                    </li>
                                    <li>
                                        <a class="list-link" href="#">
                                            <i class="far fa-search"></i>
                                            <span>how to clear payments</span> in Accounts
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Topbar -->
            <div id="navbar-top-main" class="navbar-top  navbar-dark bg-dark border-bottom">
                <div class="container">
                    <div class="navbar-nav align-items-center">
                        <div class="d-none d-lg-inline-block">
        <!--                    <span class="navbar-text mr-3">ShuleSoft</span>-->
                        </div>
                        <div>
                            <ul class="nav">
                                <li class="nav-item dropdown ml-lg-2 dropdown-animate" data-toggle="hover">
                                    <a class="nav-link px-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <img alt="Image placeholder" src="{{url('template/assets/img/icons/flags/us.svg')}}">
                                        <span class="d-none d-lg-inline-block">English</span>
                                        <span class="d-lg-none">EN</span>
                                    </a>
                                    <!-- <div class="dropdown-menu dropdown-menu-sm dropdown-menu-arrow">
                                         <a href="#" class="dropdown-item">
                                             <img alt="Image placeholder" src="{{url('template/assets/img/icons/flags/tz.svg')}}">Swahili</a>
                                     </div>-->
                                </li>
                            </ul>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-sm-0"></div>
                            <div class="col-lg-3 col-sm-12 col-md-12">

                                <?php
                                if (strlen(request('source') > 2) && sha1(request('source')) == request('token')) {
                                    ?>
                                    <div class="d-none d-lg-inline-block alert alert-warning">

                                        <span class="badge badge-warning">School Name <b><?= request('source') ?></b> is not Registered. Kindly contact ShuleSoft Team</span>
                                    </div>
                                <?php } else { ?>

                                    <!-- <div class="d-none d-lg-inline-block">

                                        <a href="{{url('digital')}}"><span class="badge badge-warning">ShuleSoft Digital Learning Solution & COVID-19 Response</span></a>
                                    </div> -->
                                <?php } ?>
                            </div>
                            <div class="col-lg-3 col-sm-0"></div>
                        </div>
                        <div class="ml-auto">
                            <ul class="nav">

                                <!-- <li class="nav-item ">
                                    <a class="nav-link " href="{{url('support')}}">ShuleSupport</a>
                                </li> -->
                                <li class="nav-item">
                                <a class="nav-link " href="{{url('contact-us')}}" >
                                <button class="btn btn-outline-white my-2 my-sm-0">Contact Us</button></a>
                            </li>
                                <!-- <li class="nav-item">
                                     <a href="#" class="nav-link" data-action="search-open" data-target="#search-main"><i class="far fa-search"></i></a>
                                 </li>-->
                                <!-- <li class="nav-item">
                                     <a class="nav-link" href="#our-clients"><i class="far fa-user-circle"></i> Login</a>
                                 </li>-->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main navbar -->
    

            <nav class="navbar navbar-main navbar-expand-lg navbar-fixed-top  navbar-dark bg-dark" id="navbar-main">
                <div class="container">
                    <a class="navbar-brand mr-lg-5" href="{{url('')}}">
                        <img alt="Image placeholder" src="{{url('template/assets/img/brand/white.png')}}" style="height: 50px;">
                    </a>

                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-main-collapse" aria-controls="navbar-main-collapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbar-main-collapse">
                        <ul class="navbar-nav align-items-lg-center">
                            <!--<li class="nav-item dropdown dropdown-animate" data-toggle="hover">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Our Partners</a>
                                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-arrow py-0">
                                    <div class="list-group">
                                        <a href="our-partners#educational_institutions" class="list-group-item list-group-item-action">
                                            <div class="media d-flex align-items-center">
                                                <img alt="Image placeholder" src="{{url('template/assets/img/icons/dusk/svg/presentation.svg')}}" class="img-saturate" style="width: 50px;">
                                                <div class="media-body ml-3">
                                                    <h6 class="mb-1">Educational Institutions</h6>
                                                    <p class="mb-0">We have partnered to make sure whatever is released goes through ShuleSoft</p>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="our-partners#financial_institutions" class="list-group-item list-group-item-action">
                                            <div class="media d-flex align-items-center">
                                                <img alt="Image placeholder" src="{{url('template/assets/img/icons/dusk/svg/business.svg')}}" class="img-saturate" style="width: 50px;">
                                                <div class="media-body ml-3">
                                                    <h6 class="mb-1">Financial Institutions</h6>
                                                    <p class="mb-0">Financial institutions play a huge role in financial inclusion</p>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="our-partners#content_developers" class="list-group-item list-group-item-action">
                                            <div class="media d-flex align-items-center">
                                                <img alt="Image placeholder" src="{{url('template/assets/img/icons/dusk/svg/sharing-content.svg')}}" class="img-saturate" style="width: 50px;">
                                                <div class="media-body ml-3">
                                                    <h6 class="mb-1">Content Developers</h6>
                                                    <p class="mb-0">Content Developers</p>
                                                </div>
                                            </div>
                                        </a>
                            <!-- <a href="pages/pages-shop#" class="list-group-item list-group-item-action">
                                 <div class="media d-flex align-items-center">
                                     <img alt="Image placeholder" src="{{url('template/assets/img/icons/dusk/svg/in-progress.svg')}}" class="img-saturate" style="width: 50px;">
                                     <div class="media-body ml-3">
                                         <h6 class="mb-1">Schools</h6>
                                         <p class="mb-0">Explore the schools partnering with us.</p>
                                     </div>
                                 </div>
                             </a>
                         </div>
                     </div>
                 </li>-->
                        </ul>
             
                        <ul class="navbar-nav align-items-lg-center ml-lg-auto">
                            <!-- <li class="nav-item">
                                <a class="nav-link" href="{{url('faq')}}">FAQ</a>
                            </li> -->
                            
                            <!--                    <li class="nav-item">
                                                    <a href="{{url('demo-request')}}" class="nav-link">Public Relations</a>
                                                </li>-->
                            
                             <li>
                            <li class="nav-item dropdown dropdown-animate" data-toggle="hover">
                        <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Resources<i class="fas fa-caret-down px-2" ></i></a>
                        <div class="dropdown-menu dropdown-menu-single mt-1">
                         
                            <a href="https://blog.shulesoft.com" class="dropdown-item"><i class="fa fa-file-edit" style="color:#1cbfa2;"></i>News</a>
                          
                            <a href="https://forum.shulesoft.com" class="dropdown-item"><i class="fa fa-users" style="color:#1cbfa2;"></i>Community</a>
                            <a href="#" class="dropdown-item"><i class="fa fa-tv" style="color:#1cbfa2;"></i>Events</a>
                            <a href="partners" class="dropdown-item"><i class="fa fa-handshake-alt" style="color:#1cbfa2;"></i>Partners</a>
                            <a href="{{url('faq')}}" class="dropdown-item"><i class="fa fa-question-circle" style="color:#1cbfa2;"></i>FAQ</a>

                            
                    </li>
                            <li class="nav-item">
                                <a href="associates" class="nav-link">Associates</a>
                            </li>
                            
                            <li>
                            <li class="nav-item dropdown dropdown-animate" data-toggle="hover">
                        <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Company<i class="fas fa-caret-down px-2" ></i></a>
                        <div class="dropdown-menu dropdown-menu-single mt-1">
                            <a href="http://www.inetstz.com/about" class="dropdown-item"><i class="fa fa-exclamation-circle" style="color:#1cbfa2;"></i>About Us</a>
                            
                            <a href="#" class="dropdown-item"><i class="fa fa-newspaper" style="color:#1cbfa2;"></i>Press</a>
                            <a href="http://bit.do/shulesoft_career" class="dropdown-item"><i class="fa fa-chart-line" style="color:#1cbfa2;"></i>Career</a>
                            <a href="{{url('contact-us')}}" class="dropdown-item"><i class="fa fa-envelope" style="color:#1cbfa2;"></i>Contact</a>
                            <a href="{{url('privacy')}}" class="dropdown-item"><i class="fa fa-lock" style="color:#1cbfa2;"></i>Privacy</a>

                            
                    </li>

                            </li>
                            <!-- <li class="nav-item">
                                <a href="live-study" class="btn btn-sm btn-warning btn-circle"> Live Study</a>
                            </li> -->
                            <li class="nav-item">
                                <a href="join-now" class="btn btn-sm btn-light btn-circle">Join ShuleSoft (only Schools)</a>
                            </li>

                        </ul>

                    </div>
                </div>
            </nav>

        </header>
