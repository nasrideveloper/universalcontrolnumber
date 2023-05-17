@extends('website.layout')
@section('content')
<main>
    <section class="slice bg-gradient-primary pb-50">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-5">
                    <h1 class="text-white">Request demo</h1>
                    <p class="lead text-white mt-4">Do you need to take a closer look at ShuleSoft to either decide or convince your team to make use of it? Please fill the form below</p>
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
                            <p class="lead my-4">Whether you are a school owner, teacher, education stakeholder or education activist and needs to know more through demonstration, let us know and we’ll get in touch. Otherwise…</p>

                            <div>
                                <a class="btn btn-sm btn-primary btn-block" href="download-brochure">Download brochure <i class="fas fa-cloud-download"></i></a>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="col-lg-9">
                    <!-- Change avatar -->

                    <div class="card bg-gradient-warning border-0 shadow mb-4">
                        <div class="card-body py-3">
                            <div class="row row-grid align-items-center">
                                <div class="col-lg-8">
                                    <div class="media align-items-center">
                                        <div class="media-body">
                                            <h5 class="text-white mb-0">Please fill the form below to get access to our demo system</h5>
                                            <span class="text-white">We will get back to you as soon as possible</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div id="school_with_shulesoft"></div>
 <div id="school_reg_form">
                    <form id="demo-request-form">
                        <!-- General -->

                        <div class="page-inner-header mb-4">
                            <h5 class="mb-1">Personal information</h5>

                            <p class="text-muted mb-0">You can help us, by filling your data, create you a much better experience using our website.</p>

                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Full name</label>
                                    <input class="form-control required" required type="text" id="name" name="name" placeholder="Enter your full name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Phone number</label>
                                    <input class="form-control" name="phone" required type="text" id="phone" placeholder="Also your phone number">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label ">Email</label>
                                    <input class="form-control" required type="email" name="email" id="email" placeholder="e.g name@shulesoft.africa">
                                    <small class="form-text text-muted mt-2">This is the main email address that we'll send demo request details to.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-control-label">Your Title</label>
                                    <select class="form-control" name="title">
                                        <option value=""></option>
                                        <option value="Director" class="form-control">Director</option>
                                        <option value="School Manager" class="form-control">School Manager</option>
                                        <option value="Head Teacher" class="form-control">Head Teacher</option>
                                        <option value="Academic Teacher" class="form-control">Academic Teacher</option>
                                        <option value="Accountant" class="form-control">Accountant</option>
                                        <option value="IT Person" class="form-control">IT Person</option>
                                    </select>
                                    <span>You need to be a person who can make a decision in a school for request to be accepted</span>
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="pt-5 mt-5 delimiter-top">

                            <div class="page-inner-header mb-4">
                                <h5 class="mb-1">School details</h5>

                                <p class="text-muted mb-0">Fill in your school info for customization of your demo</p>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Country</label>
                                        <select class="form-control" id="country_select" name="country_id">
                                   
                                            <?php
                                            $countries = DB::table('constant.refer_countries')->get();
                                            foreach ($countries as $country) {
                                                echo '<option value="' . $country->id . '" class="form-control" id="cv' . $country->id . '">' . $country->country . '</option>';
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">School name</label>
                                        <div id="tz_schools">
                                            <input class="form-control"  name="school_id" id="school_name" type="text" placeholder="Enter your school name" value=""  required="" onchange="check_school()">
                                            <span><a href="#" data-toggle="modal" data-target="#exampleModal">If your school is not available, click here to add</a></span>
                                        </div>
                                        <div id="not_tz_schools" style="display: none">
                                            <input class="form-control"  name="school" type="text" placeholder="Enter your school name" value=""  required="">
                                        </div>
                                        
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-12">
                                <div class="media align-items-center" id="country_status" style="display: none">
                                    <div class="media-body alert alert-warning">
                                        <br/>

                                        <h5 class="">You need ShuleSoft to operate in <span id="country_name"></span> ?</h5>
                                        <span class="">Thanks for your interest <br/>
                                            We want to provide a customized solution for your country as well. <a href="https://docs.google.com/forms/d/e/1FAIpQLSf371gfwuyYt3vxM2MRxOx_Iya-9-NEJQJCcqiTEKvz-gQT-w/viewform" target="_blank">Kindly click here, </a> to assist us extending this solution to your country as well :) </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="sr-only">Type your message</label>
                                        <textarea class="form-control form-control-lg textarea-autosize" id="message" required rows="5" name="message" placeholder="Type your message"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <input hidden name="form-type" value="demo-request">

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
                            <a onclick="submitMessage()" class="btn btn-sm btn-primary btn-block btn-icon text-white">Send details</a>

                        </div>
                    </form>
 </div>
                </div>
            </div>
        </div>
    </section>

</main>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog large" role="document">
        <form action="#" method="post" id="add_school">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Register Your School</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label for="School">School Name</label>
                        
                        <input type="text" required="required" class="form-control" name="school_name" id="school_name" aria-describedby="School" placeholder="Enter School Name" > 
                        <small id="School" class="form-text text-muted">As Registered by Government Agencies</small>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="Registration">Registration Number</label>
                                <input type="text" required="required" name="registration_number" class="form-control" id="Registration" aria-describedby="Registration" placeholder="Enter Registration">
                                <small id="emailHelp" class="form-text text-muted">As Registered by Government Agencies</small>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="Level">Level</label>
                                <select class="form-control" name="level">
                                    <option>Nursery</option>
                                    <option>Primary</option>
                                    <option>Secondary</option>

                                </select>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6"> <div class="form-group">
                                <label for="Location">Location</label>

                                <select class="form-control select2" name="location">
                                    <option></option>
                                    <?php
                                    $schools = DB::select("select distinct ward||' - '||district||' - '||region as location from admin.schools");
                                    foreach ($schools as $school) {
                                        ?>
                                        <option value="<?= $school->location ?>"><?= $school->location ?></option>
                                    <?php } ?>
                                </select>
                                <span>Ward -District -Region</span>
                            </div></div>
                        <div class="col-lg-6"> <div class="form-group">
                                <label for="Ownership">Ownership</label>
                                <select class="form-control select2" name="ownership">
                                    <option>Government</option>
                                    <option>Private -Personal/company Ownership</option>
                                    <option>Private -Church Ownership</option>
                                    <option>Private -Islamic School</option>
                                    <option>Private -Association/group Ownership</option>
                                </select>

                            </div></div>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-primary" id="add_school_btn">Save changes</button>
                </div>

            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://select2.github.io/select2/select2-3.5.2/select2.css">
<script type="text/javascript" src="https://www.shulesoft.co/public/select2/select2.js"></script>
<script>
       function check_school() {
                                    var school_id = $('#school_name').val();
                                    $.ajax({
                                        type: 'GET',
                                        url: "<?= url('check_school') ?>",
                                        data: "school_id=" + school_id,
                                        dataType: "html",
                                        success: function (data) {
                                            if (data != '') {

                                                $('#school_with_shulesoft').html(data);
                                                $('#school_reg_form').hide();
                                            } else {
                                                $('#school_with_shulesoft').html(data);
                                                $('#school_reg_form').show();
                                            }

                                        }
                                    });

                                }
    add_school = function () {
                                    $('#add_school_btn').mousedown(function () {
                                        var data = $('#add_school').serialize();
                                        $.ajax({

                                            type: 'POST',
                                            url: '<?= url('join-now') ?>',
                                            data: data,
                                            success: function (data) {
                                                if (data == '1') {
                                                    Swal(':-)', 'Your school has been added successfull!', 'success');
                                                } else {
                                                    Swal(':-)', data, 'warning');
                                                }
                                            },
                                            error: function (data) {

                                                Swal(':-)', 'Sorry, there appears to be a problem submitting your request, please try again later', 'warning');

                                            }
                                        });
                                    });
                                }
                                $(document).ready(add_school);
                                $(".select2").select2({placeholder: "Select ", maximumSelectionSize: 20});
                                $("#location").select2({
                                    minimumInputLength: 2,
                                    //  tags: [],
                                    allowClear: true,
                                    width: "resolve",
                                    ajax: {
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        },
                                        url: '<?= url('get_location_lists') ?>',
                                        dataType: 'json',
                                        type: "GET",
                                        quietMillis: 50,
                                        data: function (term) {
                                            return {
                                                term: term,
                                                token: $('meta[name="csrf-token"]').attr('content')
                                            };
                                        },
                                        results: function (data) {
                                            return {
                                                results: $.map(data, function (item) {
                                                    return {
                                                        text: item.name,
                                                        id: item.id
                                                    };
                                                })
                                            };
                                        }
                                    }
                                });
                                $("#school_name").select2({
                                    minimumInputLength: 2,
                                    //  tags: [],
                                    ajax: {
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        },
                                        url: '<?= url('get_school_lists') ?>',
                                        dataType: 'json',
                                        type: "GET",
                                        quietMillis: 50,
                                        data: function (term) {
                                            return {
                                                term: term,
                                                token: $('meta[name="csrf-token"]').attr('content')
                                            };
                                        },
                                        results: function (data) {
                                            return {
                                                results: $.map(data, function (item) {
                                                    return {
                                                        text: item.name,
                                                        id: item.id
                                                    };
                                                })
                                            };
                                        }
                                    }
                                });
    function submitMessage() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if ($('#name').val() == '' || $('#message').val() == '' || $('#email').val() == '' || $('#phone').val() == ''
                || $('#address').val() == '' || $('#school_name').val() == '') {
            $('#warning_alert').addClass('show');
            $('#warning_alert').removeAttr('hidden');
        } else {
            Swal(':-)', 'Loading...', 'info');
            $.ajax({

                type: 'POST',
                url: 'demo-request',
                data: $('#demo-request-form').serialize(),
                success: function (data) {

                    $('#success_alert').addClass('show');
                    $('#demo-request-form').removeAttr('hidden');
                    $('#spinner').hide();
                    $('#demo-request-form').trigger("reset");
                    Swal(':-)', 'Your demo request has been received. We will get back to you ASAP', 'success')
                },
                error: function (data) {
                    $('#spinner').hide();
                    console.log('Error: ' + data);
                    $('#error_alert').removeAttr('hidden');
                    $('#error_alert').addClass('show');
                    Swal(':-(', 'Sorry, something went wrong, please try again later!', 'warning')

                }
            })

        }
    }
    country_select = function () {
        $('#country_select').change(function () {
            var id = $(this).val();
            var name = $('#cv' + id).text();
            if (id !== '1') {
                $('#country_status').show();
                $('#country_name').html(name);
                $('#tz_schools').hide();
                                        $('#not_tz_schools').show();
            } else {
                $('#country_status').hide();
                 $('#tz_schools').show();
                                        $('#not_tz_schools').hide();
            }
        });
    };
    $(document).ready(country_select);
</script>
@endsection