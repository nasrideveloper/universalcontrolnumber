@extends('website.layout')
@section('content')

    <link type="text/css" href="template/assets/vendor/animate/animate.min.css" rel="stylesheet">
    <link type="text/css" href="template/assets/vendor/swiper/css/swiper.min.css" rel="stylesheet">

    <main>
        <section class="slice slice-lg bg-gradient-warning" id="our-partners">
            <div class="position-absolute bottom-0 col-md-9 col-lg-9 col-xl-8 d-none d-md-block">
                <img alt="Image placeholder" src="template/assets/img/prv/shop-hero-model.png" class="img-fluid">
            </div>
            <div class="container pt-lg">
                <div class="row justify-content-end">
                    <div class="col-md-6 col-lg-5 text-center text-lg-left">
                        <div class="">
                            <h2 class="text-white my-4">
                                <span class="display-4 font-weight-light">Our Partners</span>
                            </h2>
                            <p class="lead text-white">Our partners play a huge role in providing a great service to our beloved clients. Below are some of our biggest partners</p>
                        </div>
                    </div>
                </div>
                <div class="row row-grid mt-lg d-none d-lg-flex">
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <a class="card-body" href="#">
                                <div class="d-flex align-items-start">
                                    <div class="icon icon-shape icon-orange rounded-circle">
                                        <img alt="Image placeholder" src="{{url('template/assets/img/icons/dusk/svg/presentation.svg')}}" class="img-saturate" style="width: 50px;">
                                    </div>
                                    <div class="icon-text px-3">
                                        <h5>Educational Institutions</h5>
                                        <p class="mb-0">All you have to do is to bring your passion. We take care of the rest.</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <a class="card-body" href="">
                                <div class="d-flex align-items-start">
                                    <div class="icon icon-shape icon-blue rounded-circle">
                                        <img alt="Image placeholder" src="{{url('template/assets/img/icons/dusk/svg/business.svg')}}" class="img-saturate" style="width: 50px;">
                                    </div>
                                    <div class="icon-text px-4">
                                        <h5>Financial Institutions</h5>
                                        <p class="mb-0">All you have to do is to bring your passion. We take care of the rest.</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <a class="card shadow" href="">
                            <div class="card-body">
                                <div class="d-flex align-items-start">
                                    <div class="icon icon-shape icon-pink rounded-circle">
                                        <img alt="Image placeholder" src="{{url('template/assets/img/icons/dusk/svg/sharing-content.svg')}}" class="img-saturate" style="width: 50px;">
                                    </div>
                                    <div class="icon-text px-4">
                                        <h5>Content Developers</h5>
                                        <p class="mb-0">All you have to do is to bring your passion. We take care of the rest.</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="shape-container" data-shape-style="wavify" data-shape-position="bottom">
                <svg width="100%" height="100%" version="1.1" xmlns="http://www.w3.org/2000/svg" class="shape-fill-white" data-toggle="wavify">
                    <defs></defs>
                    <path d="" class="shape-fill-white" />
                </svg>
            </div>
        </section>

        <section class="slice">

                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="text-center">
                                <h2 class="heading h1"><strong>Design</strong> is thinking made visual.</h2>
                                <p class="lead text-dark mt-4">Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna.</p>
                            </div>
                        </div>
                    </div>
                </div>

        </section>

        <section class="slice slice-lg bg-gradient-primary" id="our-partners2">
            <div class="shape-container" data-shape-style="wavify" data-shape-position="top" data-shape-orientation="inverse">
                <svg width="100%" height="100%" version="1.1" xmlns="http://www.w3.org/2000/svg" class="shape-fill-white" data-toggle="wavify">
                    <defs></defs>
                    <path d="" class="shape-fill-white"/>
                </svg>
            </div>
            <div class="container py-xl">
                <div class="row">
                    <div class="col-md-7 col-lg-7">

                    </div>
                    <div class="col-lg-5">
                        <h2 class="h1 text-white">Join the biggest wave of</h2>
                        <h2 class="h1 text-white d-block"><small>%</small> <strong>SALES</strong> <small>%</small></h2>
                        <p class="lead text-white mt-4">There is only that moment and the incredible certainty that everything under the sun has been written by one hand only.</p>

                        <small class="font-weight-bolder text-white mt-5">Select category:</small>
                        <div class="mt-2">
                            <button type="button" class="btn btn-secondary btn-icon-only" data-toggle="tooltip" data-placement="bottom" data-original-title="Basics">
                                <span class="btn-inner--icon"><i class="far fa-tshirt"></i></span>
                            </button>
                            <button type="button" class="btn btn-secondary btn-icon-only" data-toggle="tooltip" data-placement="bottom" data-original-title="Shoes">
                                <span class="btn-inner--icon"><i class="far fa-shoe-prints"></i></span>
                            </button>
                            <button type="button" class="btn btn-secondary btn-icon-only" data-toggle="tooltip" data-placement="bottom" data-original-title="Dresses">
                                <span class="btn-inner--icon"><i class="far fa-female"></i></span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
            <div class="shape-container" data-shape-style="wavify" data-shape-position="bottom">
                <svg width="100%" height="100%" version="1.1" xmlns="http://www.w3.org/2000/svg" class="shape-fill-white" data-toggle="wavify">
                    <defs></defs>
                    <path d="" class="shape-fill-white" />
                </svg>
            </div>
        </section>
        <section class="slice">

            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="text-center">
                            <h2 class="heading h1"><strong>Design</strong> is thinking made visual.</h2>
                            <p class="lead text-dark mt-4">Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna.</p>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <section class="slice slice-lg bg-gradient-warning" id="our-partners3">
            <div class="shape-container" data-shape-style="wavify" data-shape-position="top" data-shape-orientation="inverse">
                <svg width="100%" height="100%" version="1.1" xmlns="http://www.w3.org/2000/svg" class="shape-fill-white" data-toggle="wavify">
                    <defs></defs>
                    <path d="" class="shape-fill-white" />
                </svg>
            </div>
            <div class="container py-xl">
                <div class="row">
                    <div class="col-lg-5">
                        <h2 class="h1 text-white">Join the biggest wave of</h2>
                        <h2 class="h1 text-white d-block"><small>%</small> <strong>SALES</strong> <small>%</small></h2>
                        <p class="lead text-white mt-4">There is only that moment and the incredible certainty that everything under the sun has been written by one hand only.</p>

                        <small class="font-weight-bolder text-white mt-5">Select category:</small>
                        <div class="mt-2">
                            <button type="button" class="btn btn-secondary btn-icon-only" data-toggle="tooltip" data-placement="bottom" data-original-title="Basics">
                                <span class="btn-inner--icon"><i class="far fa-tshirt"></i></span>
                            </button>
                            <button type="button" class="btn btn-secondary btn-icon-only" data-toggle="tooltip" data-placement="bottom" data-original-title="Shoes">
                                <span class="btn-inner--icon"><i class="far fa-shoe-prints"></i></span>
                            </button>
                            <button type="button" class="btn btn-secondary btn-icon-only" data-toggle="tooltip" data-placement="bottom" data-original-title="Dresses">
                                <span class="btn-inner--icon"><i class="far fa-female"></i></span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
            <div class="shape-container" data-shape-style="wavify" data-shape-position="bottom">
                <svg width="100%" height="100%" version="1.1" xmlns="http://www.w3.org/2000/svg" class="shape-fill-white" data-toggle="wavify">
                    <defs></defs>
                    <path d="" class="shape-fill-white" />
                </svg>
            </div>
        </section>


    </main>

@endsection
@section('page-footer')
    <script src="template/assets/vendor/tweenmax/tweenmax.min.js"></script>
    <script src="template/assets/vendor/wavify/wavify.min.js"></script>

    <script src="template/assets/vendor/swiper/js/swiper.min.js"></script>
    <script src="template/assets/vendor/instafeed/instafeed.min.js"></script>
@endsection