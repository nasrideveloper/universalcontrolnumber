@extends('website.layout')
@section('content')
<style>
    label.error {
        color: #dc3545;
        font-size: 14px;
    }
</style>
    <section class="slice bg-gradient-primary">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-5">
                    <h1 class="text-white">We'd love to chat</h1>
                    <p class="lead text-white mt-4">Call us, email us, or visit our help center</p>

                    </a>
                </div>
            </div>
        </div>
    </section>


    <section id="sct_contact_form" class="slice slice-lg" data-delimiter-before="1">
        <div class="container">
            <div class="row row-grid d-flex justify-content-between">
                <div class="col-lg-6">
                    <h1 class="text-success">Contact us</h1>
                    <p class="lead">
                        For support please email <span class="text-success">support@shulesoft.africa </span> or visit the
                        Support Centre – we guarantee a fast and helpful response!

                        If you would like speak to us please complete the form below to let us know how we can help you</p>
                        @if (session('status'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('status') }}
                        </div>   
                        @endif
                    <form class="mt-5" id="contact-form" action="{{ url('contact-us') }}" method="POST" autocomplete="off">
                        @csrf
                        <div class="form-group">
                            <label class="sr-only">Full name</label>
                            <input class="form-control form-control-md" value="{{ old('name') }}" name="name" required placeholder="Full name"
                                type="text" id="name">
                                @error('name')
                                <p class="text-danger mt-2">{{$message}}</p>
                                @enderror
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label class="sr-only">Phone number</label>
                                    <input class="form-control form-control-md" value="{{ old('phone') }}" required placeholder="Phone number"
                                        name="phone" id="phone" type="text">
                                        @error('phone')
                                        <p class="text-danger mt-2">{{$message}}</p>
                                        @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label class="sr-only">Email address</label>
                                    <input class="form-control form-control-md" value="{{ old('email') }}" required placeholder="Email address"
                                        name="email" id="email" type="text">
                                        @error('email')
                                        <p class="text-danger mt-2">{{$message}}</p>
                                        @enderror
                                        
                                </div>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="sr-only">Type your message</label>
                            <textarea class="form-control form-control-md textarea-autosize" required rows="5" name="message"
                                placeholder="Type your message" id="message">{{ old('message') }}</textarea>
                        </div>

                        <div class="form-group">
                            <div class="g-recaptcha" data-sitekey={{ config('services.recaptcha.key') }}>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success  mt-4">Send message</button>

                    </form>

                </div>

                <div class="col-lg-5 ml-auto">
                    <div class="card bg-dark" style="width: 18rem;">

                        <div class="card-body">
                            <p class="card-text text-white">
                                ShamoTower, 4th Floor,
                                Along Bagamoyo Road,<br>
                                Dar es Salaam Tanzania
                            <p class="my-4 text-white">Email: <span><a href="mailto:support@shulesoft.africa"
                                        class="text-success">support@shulesoft.africa</a></span>
                                <br>Mobile: <a href="tel:+255748771580" class="text-success">+255 748 771 580</a>
                            </p>
                            <p class="my-4 text-white">Active Hours: Monday to Friday, 8:00 AM - 5:00 PM (EAT)</p>
                            <p class="my-4 text-white">With ShuleSoft, you can accomplish a lot. To know more, please give
                                us
                                a call during our active hours, drop us an email, or <a class="text-warning" href="#"
                                    data-fancybox data-type="iframe"
                                    data-src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3976.264502340835!2d39.19586282751434!3d-6.744793059642101!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4dd73e664507%3A0x5cae8928cd294366!2sShuleSoft%20-School%20Management%20System!5e0!3m2!1sen!2stz!4v1693922327368!5m2!1sen!2stz">
                                    visit our offices.</a></p>
                            </p>
                        </div>

                    </div>



                </div>

            </div>

        </div>
    </section>
@endsection
