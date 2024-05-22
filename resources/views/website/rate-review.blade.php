@extends('website.layout_rate')
@section('content')
    <main class="margin_main_container">
        <div class="container margin_60_35">
            <div class="row">
                <div class="col-lg-8">
                    <div class="box_general write_review">
                        @if (session('info'))
                            <div class="box_feat_2" style="background-color: #cff4fc">
                                <p><strong>{{ session('info') }}</strong></p>
                            </div>
                        @elseif (session('error'))
                            <div class="box_feat_2" style="background-color: #f8d7da">
                                <p><strong>{{ session('error') }}</strong></p>
                            </div>
                        @endif
                        <form action="{{ route('rate', request()->segment(2)) }}" method="POST">
                            @csrf
                            <h4>Rate and review our service to help us improve! Thanks!</h4>
                            <div class="rating_submit">
                                <div class="form-group">
                                    <label class="d-block mb-3">Overall rating</label>
                                    <span class="rating">
                                        <input type="radio" class="rating-input" id="5_star" name="rating_input"
                                            value="5"><label for="5_star" class="rating-star"></label>
                                        <input type="radio" class="rating-input" id="4_star" name="rating_input"
                                            value="4"><label for="4_star" class="rating-star"></label>
                                        <input type="radio" class="rating-input" id="3_star" name="rating_input"
                                            value="3"><label for="3_star" class="rating-star"></label>
                                        <input type="radio" class="rating-input" id="2_star" name="rating_input" online
                                            businessalue="2"><label for="2_star" class="rating-star"></label>
                                        <input type="radio" class="rating-input" id="1_star" name="rating_input"
                                            required value="1"><label for="1_star" class="rating-star"></label>
                                    </span>
                                </div>
                            </div>
                            <!-- /rating_submit -->
                            <div class="form-group">
                                <label>Your review (optional)</label>
                                <textarea class="form-control" style="height: 180px;" name="comment"
                                    placeholder="Write your review to help others learn about ShuleSoft"></textarea>
                            </div>
                            <button type="submit" class="btn_1">Submit review</button>
                        </form>
                    </div>
                </div>
                <!-- /col -->
                <div class="col-lg-4">
                    <div class="latest_review">
                        <h4>Recent reviews</h4>
                        <div class="review_listing">
                            <div class="clearfix add_bottom_10">
                                <figure><img src="{{ asset('public/css/img/default.png') }}" alt=""></figure>
                                <span class="rating"><i class="icon_star"></i><i class="icon_star"></i><i
                                        class="icon_star"></i><i class="icon_star"></i><i
                                        class="icon_star empty"></i><em>4.50/5.00</em></span>
                                <small>Teacher</small>
                            </div>
                            <h3><strong>Mr. David</strong></h3>
                            <h4>"Great Experience"</h4>
                            <p>Has been an easy to use software and simplified all my activities especially on making exam
                                reports
                                within a very short time. Thank you ShuleSoft!</p>
                            <ul class="clearfix">
                                <li><small>26 Apr 2024</small></li>
                            </ul>
                        </div>
                        <!-- /review_listing -->
                        <div class="review_listing">
                            <div class="clearfix add_bottom_10">
                                <figure><img src="{{ asset('public/css/img/default.png') }}" alt=""></figure>
                                <span class="rating"><i class="icon_star"></i><i class="icon_star"></i><i
                                        class="icon_star"></i><i class="icon_star"></i><i
                                        class="icon_star empty"></i><em>4.50/5.00</em></span>
                                <small>Parent</small>
                            </div>
                            <h3><strong>Mama Theresia</strong></h3>
                            <h4>"Perfection!"</h4>
                            <p>Perfection! Been able to track and followup my kids' academic performance from
                                anywhere.....forever
                                grateful!</p>
                            <ul class="clearfix">
                                <li><small>17 May 2024</small></li>
                            </ul>
                        </div>
                        <!-- /review_listing -->
                    </div>
                    <!-- /latest_review -->

                </div>
            </div>
            <!-- /row -->
        </div>
        <!-- /container -->
    </main>
@endsection
