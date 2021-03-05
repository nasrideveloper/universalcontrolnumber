@extends('website.layout')
@section('content')
    <style>

    </style>
<section class="slice bg-gradient-primary pb-250">
    <div class="container pt-lg">
        <div class="row">
            <div class="col-lg-5">
                <h1 class="text-white">You want to talk to us?</h1>
                <p class="lead text-white mt-4">Do you need to talk to us or visit us? Please do, drop us a message or click below to get directions to our offices</p>
                <a href="#sct_contact_form" class="btn btn-secondary btn-circle btn-icon btn-translate--hover mt-4 scroll-me">
                    <span class="btn-inner--icon"><i class="far fa-pencil-alt"></i></span>
                    <span class="btn-inner--text">Write a message</span>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="slice slice-lg pt-lg-5">
    <div class="container">
        <div class="row row-grid mt--200">
            <div class="col-lg-1">
                <!--<div class="card bg-dark opacity-container text-white overflow-hidden shadow border-0">
                    <a href="#" data-fancybox data-type="iframe" data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.565017836055!2d-122.41879278507707!3d37.77679637975909!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085809c6c8f4459%3A0xb10ed6d9b5050fa5!2sTwitter+HQ!5e0!3m2!1sen!2sro!4v1524131359924">
                        <div class="card-img-bg" style="background-image: url('template/assets/img/prv/city-1.jpg');"></div>
                        <span class="mask bg-gradient-primary opacity-9 opacity-8--hover"></span>
                        <div class="card-body px-5 py-5">
                            <div style="min-height: 250px;">
                                <h2 class="h2 text-white font-weight-bold mb-4">Northern Zone</h2>
                                <h5 class="text-white mt-4 mb-2">E: sales@shulesoft.com</h5>
                                <h5 class="text-white">T: +255 655 406 004</h5>
                            </div>
                            <span class="text-white text-uppercase font-weight-bold">
                                See on map
                                <i class="far fa-angle-right ml-2"></i>
                            </span>
                        </div>
                    </a>
                </div>-->
            </div>

            <div class="col-lg-10">
                <div class="card bg-dark opacity-container text-white overflow-hidden shadow border-0">
                    <a href="#" data-fancybox data-type="iframe" data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.1248008242837!2d39.23938731523973!3d-6.754631667928523!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4dd73e664507%3A0x5cae8928cd294366!2sShuleSoft+-School+Management+System!5e0!3m2!1sen!2stz!4v1538596341141">
                        <div class="card-img-bg" style="background-image: url('template/assets/img/prv/ShuleSoft.jpg');"></div>
                        <span class="mask bg-gradient-dark opacity-9 opacity-8--hover"></span>
                        <div class="card-body px-5 py-5">
                            <div style="min-height: 250px;">
                                <h2 class="h2 text-white font-weight-bold mb-4">Dar es Salaam</h2>
                                <h5 class="text-white mt-4 mb-2">E: sales@shulesoft.com</h5>
                                <h5 class="text-white">T: +255 655 406 004</h5>
                            </div>
                            <span class="text-white text-uppercase font-weight-bold">
                                See on map
                                <i class="far fa-angle-right ml-2"></i>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-1">
        </div>
    </div>
</section>

<section id="sct_contact_form" class="slice slice-lg" data-delimiter-before="1">
    <div class="container">
        <div class="row row-grid align-items-center">
            <div class="col-lg-6">
                <h3>Contact us</h3>
                <p class="lead">If there's something we can help you with, jut let us know. We'll be more than happy to offer you our help or work with you.</p>
                <form class="mt-5" id="contact-form">
                    <div class="form-group">
                        <label class="sr-only">Your name</label>
                        <input class="form-control form-control-lg" name="name" required placeholder="Your name" type="text" id="name">
                    </div>
                    <div class="form-group">
                        <label class="sr-only">Phone number</label>
                        <input class="form-control form-control-lg" required placeholder="Phone number" name="phone" id="phone" type="text">
                    </div>
                    <div class="form-group">
                        <label class="sr-only">Email address</label>
                        <input class="form-control form-control-lg" required placeholder="Email address" name="email" id="email" type="text">
                    </div>
                    <div class="form-group">
                        <label class="sr-only">Type your message</label>
                        <textarea class="form-control form-control-lg textarea-autosize" required rows="5" name="message" placeholder="Type your message" id="message"></textarea>
                    </div>
                    <input hidden name="form-type" value="contact-us">
                    {{csrf_field()}}
                </form>
                <div class="alert alert-success alert-shadow alert-dismissible fade" id="success_alert" hidden role="alert">
                    <strong>There you are</strong> Your message has been received by ShuleSoft.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="alert alert-danger alert-shadow alert-dismissible fade" id="error_alert" hidden role="alert">
                    <strong>Something's wrong</strong> Sorry, your message couldn't be sent.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="alert alert-warning alert-shadow alert-dismissible fade" id="warning_alert" hidden role="alert">
                    <strong>Oops!</strong> Looks like you have not filled all the fields above, please give us your name, email and your message, thanks!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <button onclick="submitMessage()" class="btn btn-dark btn-circle mt-4">Send message</button>

            </div>

            <div class="col-lg-5 ml-lg-auto">
                <h3>2nd Floor, 576 Mbezi beach,
Kinondoni,<br>32282, Dar es Salaam</h3>
                <p class="lead my-4">E: <a href="#">support@shulesoft.com</a>
                    <br>M: +255 655 406 004</p>
                <p>With ShuleSoft, you can accomplish a lot, to know more please give us a call, drop us an email or <a href="#" data-fancybox data-type="iframe" data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d990.581015758698!2d39.215595703132955!3d-6.7302590333376155!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4dd73fab7487%3A0x4b718f1295448aec!2sINETS%20Company%20Limited!5e0!3m2!1sen!2stz!4v1598964041645!5m2!1sen!2stz"> visit our offices.</a></p>
                
             
                
            </div>

        </div>

    </div>
</section>

    <script>
        function submitMessage(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });



            if($('#name').val() == '' || $('#message').val() == '' || $('#email').val() == '' ){
                $('#warning_alert').addClass('show');
                $('#warning_alert').removeAttr('hidden');
            }else {

                Swal(':-)', 'Loading...', 'info');

                $.ajax({
                    type: 'POST',
                    url: 'contact-us',
                    data: $('#contact-form').serialize() ,
                    success: function(data){
                        $('#success_alert').addClass('show');
                        $('#success_alert').removeAttr('hidden');
                        $('#contact-form').trigger("reset");
                        Swal(':-)', 'Your message has been sent, will get back to you as soon as we receive it!', 'success')
                    },
                    error: function(data){

                        $('#error_alert').removeAttr('hidden');
                        $('#error_alert').addClass('show');
                        Swal(':-(', 'Sorry, something went wrong, your message couldn\'t be sent, please try again later!', 'warning')
                    }
                })

            }


        }
    </script>
    @endsection