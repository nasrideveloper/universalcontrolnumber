@extends('website.layout')
@section('content')

<link href="https://demo.shulesoft.com/public/assets/custom_gante.css" rel="stylesheet">
<link rel="stylesheet" href="https://demo.shulesoft.com/public/assets/css/signature-pad.css">
<main>
    <!-- <section class="slice bg-gradient-primary pb-50">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-5">
                    <h1 class="text-white">Join ShuleSoft now</h1>
                    
                </div>
            </div>
        </div>
    </section> -->


    <section class="slice">
        <div class="container">
            <div class="row row-grid">
               
                <div class="col-lg-12">
                    <!-- Change avatar -->

                    <div class="card bg-gradient-primary border-0 shadow mb-4">
                        <div class="card-body py-3">
                            <div class="row row-grid align-items-center">
                                <div class="col-lg-8">
                                    <div class="media align-items-center">
                                        <div class="media-body">
                                            <h5 class="text-white mb-0">Please fill the form below to get ShuleSoft at your school</h5>
                                            <!--<span class="text-white">Once you have filled and sent this form, we will get back to you as soon as possible and you will start using ShuleSoft</span>-->
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div id="school_with_shulesoft" >
                       
                    </div>
                    <div id="school_reg_form">
                        <form id="join-now-request-form " name="join-now-request-form">
                            <!-- General -->

                            <div class="page-inner-header mb-4">
                                <h5 class="mb-1">Manager/Owner/Administrator Personal information</h5>

                                <p class="text-muted mb-0">You MUST be in the highest position to make a decision for this software to be used in your school.</p>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Full name</label>
                                        <input class="form-control" type="text" name="name" id="name" placeholder="First name  Last name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Phone number</label>
                                        <input class="form-control" name="phone" required type="text" id="phone" placeholder="Start with country code">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Email</label>
                                        <input class="form-control" required type="email" name="email" id="email" placeholder="e.g name@shulesoft.com">
                                        <small class="form-text text-muted mt-2">Only active email address.</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Your Title</label>
                                        <select class="form-control" id="title" name="title">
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
                            <div class="pt-5 delimiter-top">

                                <div class="page-inner-header mb-4">
                                    <h5 class="mb-1">School details</h5>

                                    <p class="text-muted mb-0">Fill in your school information now</p>

                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-control-label">Country</label>
                                            <select class="form-control" id="country_select" required="" name="country_id">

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
                                                <span><a href="#" data-toggle="modal" data-target="#exampleModal">If your school is not available, click here to add</a> </span>
                                            </div>
                                            <div id="not_tz_schools" style="display: none">
                                                <input class="form-control"  name="school" type="text" placeholder="Enter your school name" value=""  required="">
                                            </div>

                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-4" id="school_levels">
                                        <div class="form-group">
                                            <label class="form-control-label">School Levels Available</label>
                                            <div class="col-sm-12">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" class="school_level" name="classlevel[]" value="A-level"> A-level 
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" class="school_level" name="classlevel[]" value="O-level"> O-level 
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" class="school_level" name="classlevel[]" value="Primary"> Primary 
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" class="school_level"  name="classlevel[]" value="Nursery"> Nursery 
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8" id="school_zones">
                                        <div class="form-group">
                                            <label class="form-control-label">Select School Zone </label>
                                            <div class="col-sm-12">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"  value="+255765991469"> Eastern Zone (Dar, Pwani , Morogoro) 
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"  value="+255786294394"> Central Zone (Dodoma, Singida)
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"  value="+255627126788"> Northern Zone (Arusha, Tanga, Kilimanjaro)
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"   value="+255763800004"> Western Zone (Kigoma,Tabora,Shinyanga,Simiyu,Geita) 
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"   value="+255783980922"> Southern Highlands (Mbeya,Iringa, Njombe) 
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"   value="+255744886903"> Lake Zone (Mwanza,Kagera, Mara) 
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="media align-items-center" id="country_status" style="display: none">
                                            <div class="media-body alert alert-warning">
                                                <br/>

                                                <h5 class="">You need ShuleSoft to operate in <span id="country_name"></span> ?</h5>
                                                <span class="">Thanks for your interest <br/>
                                                    We want to provide a customized solution for your country as well. <a href="https://docs.google.com/forms/d/e/1FAIpQLSf371gfwuyYt3vxM2MRxOx_Iya-9-NEJQJCcqiTEKvz-gQT-w/viewform" target="_blank">Kindly click here, </a> to assist us extending this solution to your country as well :) </span>
                                            </div>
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

                            <div class="row">
                                <div class="col-md-12" id="school_levels">

                                    <div class="form-group" style="border: 1px dashed; ">
                                        <label class="form-control-label">Account Name</label>
                                        <div class="row">
                                            <div class="col-lg-2">  <b style="font-size: 2.4em;"> https://</b> </div>
                                            <div id="col-lg-6">
                                                <input style="max-width: 13em;
                                                       resize: none;border:none" class="form-control " id="school_username" name="username" type="text" placeholder="school name" value=""  required="" onkeyup="validateForm()"> 

                                            </div>
                                            <div id="col-lg-4">
                                                <b style="font-size: 2.4em;">.shulesoft.com</b>
                                            </div>
                                        </div>
                                        <small  style="max-width: 13em;" id="username_message_reply"></small>
                                    </div>
                                    <hr>
                                    <div class="form-group">
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="bs-example" data-example-id="simple-jumbotron">
                                                <div class="jumbotron" style="background: none !important">
                                                    <div id="signature-pad" class="m-signature-pad col-md-12 col-sm-12">
                                                        <div class="m-signature-pad--body">
                                                            <canvas width="100" height="100"></canvas>
                                                        </div>
                                                        <div class="m-signature-pad--footer">
                                                            <div class="description"> <p>Add Your Signature to authorize (Work the best in mobile phones or touch screen computers)</p></div>

                                                            <button class="btn btn-warning pull-left" data-action="clear" onclick="return false">Clear Signature</button>
                                                            <!--<button class="btn btn-success pull-right" data-action="save">save</button>-->

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <br/> <br/>
                                <br/>
                                <br/>
                            </div>
                            <div class="pt-2 mt-2">
    <!--                            <p class="alert alert-light">NB: This form is for schools that want to use ShuleSoft. We don't accept request from students/parents</p>-->
                                <br/>
                                <p><input type="checkbox" value="1" checked="" name="accept"/> I Accept <a href="<?= url('/privacy') ?>" target="_blank">Terms and Conditions</a></p>

                               <div class="col-sm-3">
                               <button type="button" id="save_btn"  data-action="save" class="btn btn-sm btn-primary btn-block btn-icon">Send details</button>
                               </div>
                                <span class="btn-inner--icon" hidden id="spinner"><i class="fas fa-spinner"></i></span>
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
                        <input type="text" required="required" class="form-control" name="school_name" id="new_school_name" aria-describedby="School" placeholder="Enter School Name"> 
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
                                    $schools = DB::select("
                                    select distinct a.name||' - '||b.name||' - '||c.name as location from admin.wards a, admin.districts b, admin.regions c
	where a.district_id=b.id and b.region_id=c.id
                                    ");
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
<script type="text/javascript" src="<?php echo url('public/select2/select2.js'); ?>"></script>
<script src="https://demo.shulesoft.com/public/assets/js/signature_pad.js"></script>
<!--<script src="https://demo.shulesoft.com/public/assets/js/app.js"></script>-->
<script>
                                         //window.location.href='htpps://stjosephcathedral.shulesoft.com/install/index';
                                       
                                                                $(document).ready(function () {
                               
                                                                    $('.phoneNumber').blur(function () {
                                                                        if ($('.phoneNumber').intlTelInput('isValidNumber')) {
                                                                            alert('well');
                                                                            $("#phone").val($(".phoneNumber").intlTelInput("getNumber"));
                                                                            $(".username").val("0" + $(".phoneNumber").intlTelInput("getNumber", "intlTelInputUtils.numberFormat.NATIONAL"));
                                                                            $('#error-msg').hide();
                                                                            $('#valid-msg').show().css('color', 'green');
                                                                        } else {
                                                                            // $('#phone_number').val('');
                                                                            $('#error-msg').show().css('color', 'red');
                                                                            $("#phone").val('');
                                                                            $("#username").val('');
                                                                        }
                                                                    });
                                                                    // $(".phoneNumber").intlTelInput();
                                                                });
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
                                                                $('#country_select').change(function () {
                                                                    var id = $(this).val();
                                                                    var name = $('#cv' + id).text();
                                                                    if (id !== '1') {
                                                                        $('#country_status').hide();
                                                                        $('#country_name').html(name);
                                                                        $('#tz_schools').hide();
                                                                        $('#not_tz_schools').show();
                                                                        $('#school_levels').hide();
                                                                    } else {
                                                                        $('#country_status').hide();
                                                                        $('#tz_schools').show();
                                                                        $('#not_tz_schools').hide();
                                                                        $('#school_levels').show();
                                                                    }
                                                                });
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
                                                                $("#school_name").change(function () {
                                                                    var school = $(this).val();
                                                                    $.ajax({

                                                                        type: 'GET',
                                                                        url: '<?= url('get_username') ?>',
                                                                        data: {school: school},
                                                                        success: function (data) {
                                                                            $('#school_username').val(data);
                                                                        }
                                                                    });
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

                                                                    if ($('#name').val() == '' || $('#message').val() == '' || $('#email').val() == '' || $('#phone').val() == ''
                                                                            || $('#address').val() == '' || $('#school_name').val() == '' || $('#students_number').val() == '' || $('#registration_number').val() == '') {
                                                                        $('#warning_alert').addClass('show');
                                                                        $('#warning_alert').removeAttr('hidden');
                                                                    } else {
                                                                        Swal(':-)', 'Loading...', 'info');

                                                                        $.ajax({

                                                                            type: 'POST',
                                                                            url: '<?= url('join_now_request') ?>',
                                                                            data: {name: $('#name').val(), email: $('#email').val(), school_id: $('#school_name').val(), school_level: $('.school_level').val(), title: $('#title').val(), phone: $('#phone').val(), country_id: $('#country_select').val()},
                                                                            dataType: 'JSON',
                                                                            success: function (data) {
                                                                                $('#success_alert').addClass('show');
                                                                                $('#join-now-request-form').removeAttr('hidden');
                                                                                $('#spinner').hide();
                                                                                $('#join-now-request-form').trigger("reset");
                                                                                Swal(':-)', data.message, data.status);
                                                                            },
                                                                            error: function (data) {
                                                                                $('#spinner').hide();
                                                                                console.log(data);
                                                                                $('#error_alert').removeAttr('hidden');
                                                                                $('#error_alert').addClass('show');
                                                                                Swal(':-)', 'Sorry, there appears to be a problem submitting your request, please try again later', 'warning')

                                                                            }
                                                                        })

                                                                    }
                                                                }
                                                                //digital signature
                                                                var wrapper = document.getElementById("signature-pad"),
                                                                        clearButton = wrapper.querySelector("[data-action=clear]"),
                                                                        saveButton = wrapper.querySelector("[data-action=save]"),
                                                                        canvas = wrapper.querySelector("canvas"),
                                                                        signaturePad;

// Adjust canvas coordinate space taking into account pixel ratio,
// to make it look crisp on mobile devices.
// This also causes canvas to be cleared.
                                                                function resizeCanvas() {
                                                                    // When zoomed out to less than 100%, for some very strange reason,
                                                                    // some browsers report devicePixelRatio as less than 1
                                                                    // and only part of the canvas is cleared then.
                                                                    var ratio = Math.max(window.devicePixelRatio || 1, 1);
                                                                    canvas.width = canvas.offsetWidth * ratio;
                                                                    canvas.height = canvas.offsetHeight * ratio;
                                                                    canvas.getContext("2d").scale(ratio, ratio);
                                                                }

                                                                window.onresize = resizeCanvas;
                                                                resizeCanvas();

                                                                signaturePad = new SignaturePad(canvas);
                                                                signaturePad.penColor = "rgb(66, 133, 244)";
//signaturePad.minWidth = 5;
//signaturePad.maxWidth = 10;

                                                                clearButton.addEventListener("click", function (event) {
                                                                    signaturePad.clear();
                                                                });

                                                                $('#save_btn').click(function (event) {


                                                                    if (signaturePad.isEmpty()) {
                                                                        swal('No signature', "Please provide signature first.");
                                                                    } else {
                                                                        signaturePad.removeBlanks();

                                                                        //Save the signature string on the server
                                                                        $.ajaxSetup({
                                                                            headers: {
                                                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                            }
                                                                        });
                                                                        var img = signaturePad.toDataURL("image/png");
                                                                        //console.log(img);
                                                                        var username=$('#school_username').val();
                                                                        $.ajax({
                                                                            type: 'POST',
                                                                            url: '<?= url('join_now_request') ?>',
                                                                            data: {name: $('#name').val(), email: $('#email').val(), school_id: $('#school_name').val(), school_level: $('input[name="classlevel"]:checked').serialize(), title: $('#title').val(), phone: $('#phone').val(), username: username, country_id: $('#country_select').val(), signature: img},
                                                                            dataType: 'JSON',
                                                                            success: function (data) {

                                                                                console.log('SUCCESS: ' + data);
                                                                                if (data.status == 'success') {
                                                                                    window.location.href = 'https://' + username + '.shulesoft.com/install/index';
                                                                                 
                                                                                    swal({
                                                                                        type: 'success',
                                                                                        title: 'Captured',
                                                                                        text: "Success. Your system will be created and you will be notified  !."}, function () {
                                                                                        //window.location.replace('signature');

                                                                                    });

                                                                                    $('#success_alert').addClass('show');
                                                                                    $('#join-now-request-form').removeAttr('hidden');
                                                                                    $('#spinner').hide();
                                                                                    $('#join-now-request-form').trigger("reset");
                                                                                } else
                                                                                    swal({
                                                                                        type: 'warning',
                                                                                        title: 'Could not Save',
                                                                                        text: "Signature not captured!. Please retry"});
                                                                            },
                                                                            error: function (data) {

                                                                                console.log('ERROR ' + data);
                                                                                swal({
                                                                                    type: 'warning',
                                                                                    title: 'No signature',
                                                                                    text: "Signature not captured!. Please retry"});
                                                                            }
                                                                        });
                                                                        // window.open(signaturePad.toDataURL());
                                                                    }
                                                                });

                                                                SignaturePad.prototype.removeBlanks = function () {
                                                                    var imgWidth = this._ctx.canvas.width;
                                                                    var imgHeight = this._ctx.canvas.height;
                                                                    var imageData = this._ctx.getImageData(0, 0, imgWidth, imgHeight),
                                                                            data = imageData.data,
                                                                            getAlpha = function (x, y) {
                                                                                return data[(imgWidth * y + x) * 4 + 3]
                                                                            },
                                                                            scanY = function (fromTop) {
                                                                                var offset = fromTop ? 1 : -1;

                                                                                // loop through each row
                                                                                for (var y = fromTop ? 0 : imgHeight - 1; fromTop ? (y < imgHeight) : (y > -1); y += offset) {

                                                                                    // loop through each column
                                                                                    for (var x = 0; x < imgWidth; x++) {
                                                                                        if (getAlpha(x, y)) {
                                                                                            return y;
                                                                                        }
                                                                                    }
                                                                                }
                                                                                return null; // all image is white
                                                                            },
                                                                            scanX = function (fromLeft) {
                                                                                var offset = fromLeft ? 1 : -1;

                                                                                // loop through each column
                                                                                for (var x = fromLeft ? 0 : imgWidth - 1; fromLeft ? (x < imgWidth) : (x > -1); x += offset) {

                                                                                    // loop through each row
                                                                                    for (var y = 0; y < imgHeight; y++) {
                                                                                        if (getAlpha(x, y)) {
                                                                                            return x;
                                                                                        }
                                                                                    }
                                                                                }
                                                                                return null; // all image is white
                                                                            };

                                                                    var cropTop = scanY(true),
                                                                            cropBottom = scanY(false),
                                                                            cropLeft = scanX(true),
                                                                            cropRight = scanX(false);

                                                                    var relevantData = this._ctx.getImageData(cropLeft, cropTop, cropRight - cropLeft, cropBottom - cropTop);
                                                                    this._canvas.width = cropRight - cropLeft;
                                                                    this._canvas.height = cropBottom - cropTop;
                                                                    this._ctx.clearRect(0, 0, cropRight - cropLeft, cropBottom - cropTop);
                                                                    this._ctx.putImageData(relevantData, 0, 0);
                                                                };
                                                                function validateForm() {
                                                                    var regex = new RegExp("^[a-z]+$");
                                                                    var x = document.forms["join-now-request-form"]["username"].value;
                                                                    if (x == null || x == "") {
                                                                        $('#username_message_reply').html("Name must not be blank").addClass('alert alert-danger');
                                                                        return false;
                                                                    } else if (!regex.test(x)) {
                                                                        $('#username_message_reply').html("Name contains invalid characters (Only letters with no spaces !)").addClass('alert alert-danger');
                                                                        return false;
                                                                    } else {
                                                                        return true;
                                                                    }
                                                                }
</script>
@endsection