@extends('website.layout_rate')
@section('content')
    <main class="margin_main_container">
        <div class="container margin_60">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div id="confirm">
                        <div class="icon icon--order-success svg add_bottom_15">
                            <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72">
                                <g fill="none" stroke="#8EC343" stroke-width="2">
                                    <circle cx="36" cy="36" r="35"
                                        style="stroke-dasharray:240px, 240px; stroke-dashoffset: 480px;"></circle>
                                    <path d="M17.417,37.778l9.93,9.909l25.444-25.393"
                                        style="stroke-dasharray:50px, 50px; stroke-dashoffset: 0px;"></path>
                                </g>
                            </svg>
                        </div>
                        <h2>Review submitted!</h2>
                        <p>Thank you for rating and reviewing us! Your feedback is valuable and helps us improve our
                            services. We appreciate your time and support!</p>
                    </div>
                </div>
            </div>
            <!-- /row -->
        </div>
        <!-- /container -->

        <div class="bg_color_1">
            <div class="container margin_60_35">
                <div class="row">
                    <div class="col-lg-4">
                        <a href="{{ url('/contact-us') }}" class="boxed_list">
                            <i class="pe-7s-help2"></i>
                            <h4>Need Help?</h4>
                            <p>We're here to assist you. Please reach out if you have any questions or need support.</p>

                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="{{ url('join-now') }}" class="boxed_list">
                            <i class="pe-7s-paper-plane"></i>
                            <h4>Join ShuleSoft</h4>
                            <p>Become a part of ShuleSoft and enjoy our comprehensive solutions for your needs.</p>

                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="https://blog.shulesoft.africa" class="boxed_list">
                            <i class="pe-7s-video"></i>
                            <h4>ShuleSoft Blog</h4>
                            <p>Stay updated with the latest insights and trends in education technology.</p>
                        </a>
                    </div>
                </div>
                <!-- /row -->
            </div>
            <!-- /container -->
        </div>
        <!-- /bg_color_1 -->
    </main>
@endsection
