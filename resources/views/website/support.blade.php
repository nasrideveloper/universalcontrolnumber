@extends('website.layout')
@section('content')
    <style>
        .slice-lg {
            padding-top: 7rem !important;
            padding-bottom: 11rem !important;
        }
    </style>
    <main>
    <!-- Spotlight -->
    <section class="slice slice-lg bg-cover bg-size--cover" style="background-image: url({{url('template/assets/img/backgrounds/support-backdrop.jpg')}});">
        <span class="mask bg-gradient-dark opacity-3"></span>
        <div class="container pt-lg pb-lg-md">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <h2 class="mb-4 text-white">How can we help?</h2>
                   <!-- <form id="support_search">
                        <div class="form-group bg-white rounded px-2 py-2 shadow">
                            <div class="row">
                                <div class="col-8 col-md-9">
                                    <div class="input-group input-group-transparent">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text border-0"><i class="far fa-search"></i></span>
                                        </div>
                                        <input type="text" class="form-control border-0 shadow-none" placeholder="Search for answers ...">
                                    </div>
                                </div>
                                <div class="col-4 col-md-3">
                                    <button type="button" class="btn btn-block btn-primary">
                                        <span class="d-block d-md-none"><i class="far fa-search"></i></span>
                                        <span class="d-none d-md-block">Search</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!--<small class="form-text text-white">Popular searches: <a href="#" class="text-white font-weight-bold">How to login</a>, <a href="#" class="text-white font-weight-bold">How to view report</a>, <a href="#" class="text-white font-weight-bold">I forgot my password</a></small>
                    </form>-->
                </div>
            </div>
        </div>
        <a href="#sct-topics" class="tongue tongue-bottom tongue-white scroll-me">
            <i class="far fa-angle-down"></i>
        </a>
    </section>

    <section class="slice" id="sct-topics">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="list-group list-group-space">
                        <a href="http://support.shulesoft.africa"  class="list-group-item list-group-item-action d-flex flex-column flex-md-row align-items-center px-5 py-4 text-center text-md-left">
                            <div class="mr-md-5 mb-4 mb-md-0">
                                <i class="far fa-ticket-alt fa-4x text-muted"></i>
                            </div>
                            <div class="list-group-content">
                                <h5 class="h6">ShuleSoft Support ticketing system</h5>
                                <div class="media d-flex align-items-center">
                                    <div>
                                        <span class="avatar avatar-sm bg-primary"><i class="far fa-ticket-alt"></i></span>
                                    </div>
                                    <div>
                                        <div class="media-body pl-2">
                                            <small class="d-block">Get your queries tracked </small>
                                            <small class="d-block text-muted">Support Team</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                      <!--  <a href="#" class="list-group-item list-group-item-action d-flex flex-column flex-md-row align-items-center px-5 py-4 text-center text-md-left">
                            <div class="mr-md-5 mb-4 mb-md-0">
                                <i class="far fa-books fa-4x text-muted"></i>
                            </div>
                            <div class="list-group-content">
                                <h5 class="h6">ShuleSoft user and training manual</h5>
                                <div class="media d-flex align-items-center">
                                    <div>
                                        <span class="avatar avatar-sm bg-primary"><i class="far fa-book"></i></span>
                                    </div>
                                    <div>
                                        <div class="media-body pl-2">
                                            <small class="d-block">For all ShuleSoft users</small>
                                            <small class="d-block text-muted">Support Team</small>
                                        </div>
                                    </div>
                                </div>
                            </div
                        </a>-->
                        <a href="http://support.shulesoft.africa/kb/" class="list-group-item list-group-item-action d-flex flex-column flex-md-row align-items-center px-5 py-4 text-center text-md-left">
                            <div class="mr-md-5 mb-4 mb-md-0">
                                <i class="far fa-hands-helping fa-4x text-muted"></i>
                            </div>
                            <div class="list-group-content">
                                <h5 class="h6">ShuleSoft knowledge base</h5>
                                <div class="media d-flex align-items-center">
                                    <div>
                                        <span class="avatar avatar-sm bg-primary"><i class="fa fa-question"></i></span>
                                    </div>
                                    <div>
                                        <div class="media-body pl-2">
                                            <small class="d-block">For ShuleSoft FAQs</small>
                                            <small class="d-block text-muted">Support Team</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>
    @endsection