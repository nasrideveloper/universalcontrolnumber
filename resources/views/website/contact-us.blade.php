@extends('website.layout')
@section('content')
   
<section class="slice bg-gradient-primary">
    <div class="container pt-lg">
        <div class="row">
            <div class="col-lg-5">
                <h1 class="text-white">We'd love to chat</h1>
                <p class="lead text-white mt-4">Call us, email us,  or visit our help center</p>
            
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
                For support please email  <span class="text-success">support@shulesoft.com </span> or visit the Support Centre – we guarantee a fast and helpful response!

If you would like speak to us  please complete the form below to let us know how we can help you</p>
                <form class="mt-5" id="contact-form">
                    <div class="form-group">
                        <label class="sr-only">Your name</label>
                        <input class="form-control form-control-md" name="name" required placeholder="Your name" type="text" id="name">
                    </div>
                    <form>
  <div class="row">
    <div class="col">
    <div class="form-group">
                        <label class="sr-only">Phone number</label>
                        <input class="form-control form-control-md" required placeholder="Phone number" name="phone" id="phone" type="text">
                    </div>
    </div>
    <div class="col">
    <div class="form-group">
                        <label class="sr-only">Email address</label>
                        <input class="form-control form-control-md" required placeholder="Email address" name="email" id="email" type="text">
                    </div>
    </div>
  </div>
</form>
                   
                  
                    <div class="form-group">
                        <label class="sr-only">Type your message</label>
                        <textarea class="form-control form-control-md textarea-autosize" required rows="5" name="message" placeholder="Type your message" id="message"></textarea>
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
                <button onclick="submitMessage()" class="btn btn-success  mt-4">Send message</button>

            </div>

            <div class="col-lg-5 ml-auto">
            <div class="card bg-dark" style="width: 18rem;">
 
  <div class="card-body">
    <p class="card-text text-white">
    2nd Floor, 576 Mbezi beach,
Kinondoni,<br>3
                  2282, Dar es Salaam
                <p class="my-4 text-white">E: <span class="text-success">support@shulesoft.com</span>
                    <br>M: +255 655 406 004</p>
                <p class="my-4 text-white">With ShuleSoft, you can accomplish a lot, to know more please give us a call, drop us an email or <a class="text-warning" href="#" data-fancybox data-type="iframe" data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d990.581015758698!2d39.215595703132955!3d-6.7302590333376155!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4dd73fab7487%3A0x4b718f1295448aec!2sINETS%20Company%20Limited!5e0!3m2!1sen!2stz!4v1598964041645!5m2!1sen!2stz"> visit our offices.</a></p>
    </p>
  </div>
</div>
               
             
                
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