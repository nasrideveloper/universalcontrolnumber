@extends('website.layout')
@section('content')
    <main>

        <section class="slice pb-50 bg-gradient-primary">

            <div class="container pt-lg pb-xl-md">
                <div class="row">


                    <div class="col-12 col-md-12 col-lg-12 order-md-1 pr-md-5">
                        <!-- Heading -->
                        <h1 class=" text-center  mb-3 text-white wufoo-letter">
                            <span class=" font-weight-light"> ShuleSoft Group connect </span>

                        </h1>
                        <p class="text-center  mb-3 text-white">Empowering Managers & Directors with Seamless School
                            Management</p>
                        <!-- Text -->

                    </div>


                </div>
            </div>
        </section>
        <section class="slice slice-lg">

            <div class="container">
                <div class="py-6">
                    <div class="row row-grid justify-content-between align-items-center">
                        <div class="col-lg-5 order-lg-2">
                            <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software"
                                data-src="template/assets/img/icons/dusk/svg/group_connect.svg"
                                class="img-saturate lozad img-fluid" style="width: 400px;">
                        </div>
                        <div class="col-lg-6 order-lg-1">
                            <h5 class="h3">ShuleSoft Group Connect</h5>

                            <p>
                                ShuleSoft Group Connect is an innovative platform designed to help school managers and
                                directors seamlessly access and manage multiple schools in one place. With Group
                                Connect, you can monitor key school data, analyze reports,
                                and make informed decisions—all from a centralized dashboard.
                            </p>
                            <a href="{{url('connect_start')}}" type="button" class="btn btn-primary" >
                                Get Started
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection
