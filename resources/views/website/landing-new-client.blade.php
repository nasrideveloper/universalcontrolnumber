@extends('website.layout')
@section('content')
<style>
    #navbar-main, .hubspot, .pt-md, .initial-message-bubble, #navbar-top-main {
        display: none;
    }
</style>
<main>
    <!--<section class="slice bg-gradient-primary pb-50" style="background-image: url(public/template/assets/img/backgrounds/img-9.jpg);">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-5">
                    <h1 class="text-white">Join ShuleSoft now</h1>
                    <p class="lead text-white mt-4">ShuleSoft is an extensible,scalable and easy to use school management system that  simplifies school operations and interconnects parents, teachers, students and other school stakeholders</p>
                </div>
            </div>
        </div>
    </section>-->
    <section class="slice slice-lg bg-cover bg-size--cover overflow-hidden" data-spotlight="fullscreen" data-separator="rounded-left" data-separator-orientation="bottom" style="background-image: url({{url('images/shulesoft-watoto.jpg')}});">
        <span class="mask bg-gradient-primary opacity-8"></span>
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <h1 class="text-white">Join ShuleSoft now</h1>
                    <p class="lead text-white mt-4">ShuleSoft is an extensible,scalable and easy to use school management system that  simplifies school operations and interconnects parents, teachers, students and other school stakeholders</p>
                </div>
            </div>
        </div>
    </section>


    <section class="slice">
        <div class="container">
            <div class="row row-grid">
                <div class="col-lg-3">

                    <div class="card" data-toggle="sticky" data-sticky-offset="100" data-negative-margin=".card-profile-cover">
                        <div class="pr-md-4 card-body">
                            <span class="badge badge-lg badge-primary opacity-8 text-uppercase ls-1 font-weight-600 mb-3">Learn More</span>
                            <p class="lead my-4">If you agree to use ShuleSoft as a school, please download the agreement form below, sign it and then send directly to <a href="mailto:sales@shulesoft.africa">sales@shulesoft.africa</a></p>

                            <div>
                                <a class="btn btn-sm btn-primary btn-block" href="<?=url('agreement-form') ?>">Agreement form <i class="fas fa-cloud-download"></i></a>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="col-lg-9">
                    <!-- Change avatar -->

                    <div class="card bg-gradient-info border-0 shadow mb-4">
                        <div class="card-body py-3">
                            <div class="row row-grid align-items-center">
                                <div class="col-lg-8">
                                    <div class="media align-items-center">
                                        <div class="media-body">
                                            <h5 class="text-white mb-0">Please fill the form below to get ShuleSoft at your school</h5>
                                            <span class="text-white">Once you have filled and sent this form, we will get back to you as soon as possible and you will start using ShuleSoft</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <form id="join-now-request-form">
                        <!-- General -->

                        <div class="page-inner-header mb-4">
                            <h5 class="mb-1">Personal information</h5>

                            <p class="text-muted mb-0">You can help us, by filling your information, create you a better yet system for you and all your stakeholders</p>

                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Full name</label>
                                    <input class="form-control" type="text" name="name" id="name" placeholder="Enter your full name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Phone number</label>
                                    <input class="form-control" name="phone" type="text" id="phone" placeholder="Also your phone number">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Email</label>
                                    <input class="form-control" required type="email" name="email" id="email" placeholder="e.g name@shulesoft.africa">
                                    <small class="form-text text-muted mt-2">This is the main email address that we'll send demo request details to.</small>
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="pt-5 mt-5 delimiter-top">

                            <div class="page-inner-header mb-4">
                                <h5 class="mb-1">School details</h5>

                                <p class="text-muted mb-0">Fill in your school info for installation of a customized sytem</p>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">School name</label>
                                        <input class="form-control" required name="school_name" id="school_name" type="text" placeholder="Enter your school name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Address/Location</label>
                                        <input class="form-control" name="address" id="address" type="text" placeholder="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">School type</label>
                                        <select name="school_level" class="form-control" multiple="">
                                            <option>Nursery</option>
                                            <option>Primary</option>
                                            <option>Secondary/High School</option>
                                        </select>
                                    </div>
                                </div>
<!--                                <div class="col-md-4">
                                    <div class="form-group" style="display:none">
                                        <label class="form-control-label">Number of students</label>
                                        <input class="form-control" required name="students_number" value="0" type="number" id="students_number" placeholder="Enter the number of students">
                                    </div>
                                </div>-->
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="form-control-label">School registration number</label>
                                        <input class="form-control" required name="school_reg_number" type="text" id="school_reg_number" placeholder="School registration number">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <input hidden name="form-type" value="join-now-request">

                        <div class="alert alert-success alert-shadow alert-dismissible fade show"  hidden id="success_alert" role="alert">
                            <strong>There you are</strong> Your message has been received by ShuleSoft.
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="alert alert-danger alert-shadow alert-dismissible fade show" hidden id="error_alert" role="alert">
                            <strong>Something's wrong</strong> Sorry, your message couldn't be sent.
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="alert alert-warning alert-shadow alert-dismissible fade" id="warning_alert" hidden role="alert">
                            <strong>Oops!</strong> Looks like you have not filled all the fields above, please give us all the details and we'll be more than happy to help you, thanks!
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="pt-2 mt-2">
                            <button type="button" onclick="submitMessage()" class="btn btn-sm btn-primary btn-block btn-icon">Send details</button>
                            <span class="btn-inner--icon" hidden id="spinner"><i class="fas fa-spinner"></i></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main>

<script>


    function submitMessage() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if ($('#name').val() == '' || $('#message').val() == '' || $('#email').val() == '' || $('#phone').val() == ''
                || $('#address').val() == '' || $('#school_name').val() == '' || $('#students_number').val() == '' || $('#registration_number').val() == '') {
            $('#warning_alert').addClass('show');
            $('#warning_alert').removeAttr('hidden');
        } else {
            Swal(':-)', 'Loading...', 'info');

            $.ajax({

                type: 'POST',
                url: '<?= url('join_now_request') ?>',
                data: $('#join-now-request-form').serialize(),
                success: function (data) {

                    $('#success_alert').addClass('show');
                    $('#join-now-request-form').removeAttr('hidden');
                    $('#spinner').hide();
                    $('#join-now-request-form').trigger("reset");
                    Swal(':-)', 'Your message has been sent, will get back to you as soon as we receive it!', 'success')
                },
                error: function (data) {
                    $('#spinner').hide();
                    console.log('Error: ' + data);
                    $('#error_alert').removeAttr('hidden');
                    $('#error_alert').addClass('show');
                    Swal(':-)', 'Sorry, there appears to be a problem submitting your request, please try again later', 'warning')

                }
            })

        }
    }
</script>
@endsection