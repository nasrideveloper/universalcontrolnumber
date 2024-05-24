@extends('website.layout')
@section('content')

<style>
    label.error {
        color: #dc3545;
        font-size: 14px;
    }
</style>
    <section class="slice bg-gradient-primary pb-50">
        <div class="container pt-lg">
            <div class="row">

                <div class="col-12 col-md-5 col-lg-6 order-md-2 text-center">
                    <!-- Image -->
                    <figure class="w-100">
                        <img alt="Image placeholder" src="{{ url('public/images/shulesoft_pattern.svg') }}"
                            class="img-fluid mw-md-120" style="opacity:0.8">
                    </figure>
                </div>
                <div class="col-12 col-md-7 col-lg-6 order-md-1 pr-md-5">
                    <!-- Heading -->
                    <h3 class="display-6 text-center text-md-left mb-3 text-white">
                        <span class="display-4 font-weight-light"> Apply to become a ShuleSoft Partner</span>

                    </h3>

                </div>


            </div>
        </div>
    </section>
    <section class="slice slice-lg">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-7 order-lg-2">
                        @if (session('status'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('status') }}
                        </div>   
                        @endif
                        <form method="post" action="{{url('register')}}" id="register" autocomplete="off">
                          @csrf
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Full Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" placeholder="Full Name">
                                    @error('name')
                                      <p class="text-danger mt-2">{{$message}}</p>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Website</label>
                                    <input type="text" name="webstite" id="webstite" value="{{ old('webstite') }}" class="form-control" placeholder="eg. shulesoft.com">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Phone Number</label>
                                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-control" placeholder="Phone Number" required>
                                    @error('phone')
                                      <p class="text-danger mt-2">{{$message}}</p>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Email</label>
                                    <input type="email"  class="form-control" id="email" value="{{ old('email') }}" placeholder="email" name="email" required>
                                    @error('email')
                                      <p class="text-danger mt-2">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="inputState">Country</label>
                                    <select class="form-control" id="country_id" required="" name="country_id">
                                      <option value="">Choose...</option>

                                        <?php
                                        $countries = DB::table('constant.refer_countries')->get();
                                        foreach ($countries as $country) {
                                            echo '<option value="' . $country->id . '" class="form-control" id="country_id' . $country->id . '">' . $country->country . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                    <div class="form-group col-md-6">
                                      <label for="partner_areas">Areas for Partnership Explanation</label>
                                      <input type="text" id="partner_areas" name="partner_areas" value="{{ old('partner_areas') }}" id="partner_areas" placeholder="Enter your explanation here" required class="form-control">
                                      @error('partner_areas')
                                      <p class="text-danger mt-2">{{$message}}</p>
                                    @enderror
                                    </div>
                            </div>

                            <div class="form-group">
                                <div class="g-recaptcha" data-sitekey={{ config('services.recaptcha.key') }}>
                                </div>
                            </div>
                            

                            <button type="submit" class="btn btn-primary mt-4">Submit</button>
                        </form>

                    </div>
                    <div class="col-lg-5 order-lg-1">
                        <div class="card mb-0 mr-lg-5">

                            <div class="card-body p-2">
                                <img alt="Image placeholder" src="{{ url('public/images/happy.svg') }}"
                                    class="img-fluid shadow rounded">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
