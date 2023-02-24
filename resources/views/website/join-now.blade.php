@extends('website.layout')
@section('content')

<link href="https://demo.shulesoft.africa/public/assets/custom_gante.css" rel="stylesheet">
<link rel="stylesheet" href="https://demo.shulesoft.africa/public/assets/css/signature-pad.css">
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

                    <div class="card bg-gradient-primary border-0 shadow mb-4 mt-4">
                        <div class="card-body py-3">
                            <div class="row row-grid align-items-center">
                                <div class="col-lg-8">
                                    <div class="media align-items-center">
                                        <div class="media-body">
                                            <h5 class="text-white mb-0">Please fill the form below to get ShuleSoft at your school</h5>
           
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div id="school_with_shulesoft" >
                       
                    </div>
                    <div id="school_reg_form">
                        <form id="join-now-request-form"  method="post" action="{{ url('join_now_request') }}" name="join-now-request-form">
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
                                        <input class="form-control" required type="email" name="email" id="email" placeholder="e.g name@shulesoft.africa">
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
                                            <div id="tz_schools">
                                            <label class="form-control-label">School name</label>
                                            
                                                <input class="form-control"  name="school_id" id="school_name" type="text" placeholder="Enter your school name"   onchange="check_school()">
                                                <span><a href="#" data-toggle="modal" data-target="#exampleModal">If your school is not available, click here to add</a> </span>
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
                                                        <input type="radio" name="school_zone"  value="+255765991469"> Central Zone (Dodoma, Singida)
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"  value="+255763800004"> Northern Zone (Arusha, Tanga, Kilimanjaro)
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"   value="+255763800004"> Western Zone (Kigoma,Tabora,Shinyanga,Simiyu,Geita) 
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="radio" name="school_zone"   value="+255763800004"> Southern Highlands (Mbeya,Iringa, Njombe) 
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
                                                <input style="max-width: 13em; resize: none;border:none" class="form-control " id="school_username" name="username" type="text" placeholder="school name" value=""  required="" onkeyup="validateForm()"> 

                                            </div>
                                            <div id="col-lg-4">
                                                <b style="font-size: 2.4em;">.shulesoft.africa</b>
                                            </div>
                                        </div>
                                        <small  style="max-width: 13em;" id="username_message_reply"></small>
                                    </div>
                                    <hr>
                                    
                                </div>
                            </div>
                            <div class="pt-2">
                                <br/>
                                <p><input type="checkbox" value="1" required name="accept"/> I Accept <a href="<?= url('/privacy') ?>" target="_blank">Terms and Conditions</a></p>
                                
                                <?=csrf_field() ?>
                               <div class="col-sm-4">
                               <button type="submit"  class="btn btn-sm btn-primary btn-block btn-icon">Send details</button>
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
        <form  id="add_school">
            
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
                        <input type="text" required="required" class="form-control" name="school_name" id="new_school_name" aria-describedby="School" id="school_name" placeholder="Enter School Name"> 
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
                                <select class="form-control" name="level" id="level">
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
                                    select distinct a.name||' - '||b.name||' - '||c.name as location, a.id from admin.wards a, admin.districts b, admin.regions c
	where a.district_id=b.id and b.region_id=c.id
                                    ");
                                    foreach ($schools as $school) {
                                        ?>
                                        <option value="<?= $school->id ?>"><?= $school->location ?></option>
                                    <?php } ?>
                                </select>
                                <span>Ward -District -Region</span>
                            </div></div>
                        <div class="col-lg-6"> <div class="form-group">
                                <label for="Ownership">Ownership</label>
                                <select class="form-control select2" name="ownership" id="ownership">
                                    <option>Government</option>
                                    <option>Private -Personal/company Ownership</option>
                                    <option>Private -Church Ownership</option>
                                    <option>Private -Islamic School</option>
                                    <option>Private -Association/group Ownership</option>
                                </select>

                            </div>
                        </div>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-primary" onclick="submitSchool()">Save changes</button>
                </div>

            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://select2.github.io/select2/select2-3.5.2/select2.css">
<script type="text/javascript" src="<?php echo url('public/select2/select2.js'); ?>"></script>

<!--<script src="https://demo.shulesoft.africa/public/assets/js/app.js"></script>-->
<script>
                                         //window.location.href='htpps://stjosephcathedral.shulesoft.africa/install/index';
                                       

            function submitSchool(){
              $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
           
                
                $.ajax({
                    type: 'POST',
                    url: 'add_new_school',
                    data: $('#add_school').serialize(),
                    success: function(data){
                        $('#add_school').trigger("reset");
                        $('#exampleModal').modal('toggle');
                        Swal(':-)', 'Your School has been added', 'success');
                    },
                    error: function(data){
                       
                        Swal(':-(', 'Sorry, something went wrong, your school couldn\'t be sent, please try again later!', 'warning');
                    }
                })
            }
        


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
                                                                        $('#school_zones').hide();
                                                                        

                                                                    } else {
                                                                        $('#country_status').hide();
                                                                        $('#tz_schools').show();
                                                                        $('#not_tz_schools').hide();
                                                                        $('#school_levels').show();
                                                                        $('#school_zones').show();
                                                                        
                                                                    }
                                                                });


                                                        function ssubmitSchool(){
                                                            data = $('#add_school').serialize();
                                                            console.log(data);
                                                             $.ajax({
                                                                type: 'POST',
                                                                headers: {
                                                                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                  },
                                                              url: 'add_new_school',
                                                              data: data,
                                                         success: function(data){
                                                        //   $('#success_alert').addClass('show');
                                                        //     $('#success_alert').removeAttr('hidden');
                                                        //     $('#add_school').trigger("reset");
                                                        //     Swal(':-)', 'Your School Have Been added', 'success');
                                                        },
                                                     error: function(data){
                                                    //    $('#error_alert').removeAttr('hidden');
                                                    //    $('#error_alert').addClass('show');
                                                    //    Swal(':-(', 'Sorry, something went wrong, your school couldn\'t be sent, please try again later!', 'warning');
                                                    //   }
                                                     }
                                                     });
                                                    }


        
                                                                // add_school = function () {
                                                                //     $('#add_school_btn').lick(function () {
                                                                //         var data = $('#add_school').serialize();
                                                                //         $.ajax({
                                                                //             method: POST,
                                                                //             url: "<?= url('add_new_school') ?>",
                                                                //             headers: {
                                                                //                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                //               },
                                                                //             data: data,
                                                                //             success: function (data) {
                                                                //                  if (data == '1') {
                                                                //                     Swal(':-)', 'Your school has been added successfull!', 'success');
                                                                //                   } else {
                                                                //                       Swal(':-)', data, 'warning');
                                                                //                   }
                                                                //             },
                                                                //             error: function (data) {

                                                                //                // Swal(':-)', 'Sorry, there appears to be a problem submitting your request, please try again later', 'warning');

                                                                //             }
                                                                //         });
                                                                //     }); 
                                                                // }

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
                                                                            data: {name: $('#name').val(), email: $('#email').val(), school_id: $('#school_name').val(), school_level: $('.school_level').val(), title: $('#title').val(), phone: $('#phone').val(), country_id: $('#country_select').val(), title: $('#title').val(),title: $('#title').val()},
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
                                                
        
                                                               

                                                                $('#save_btn').click(function (event) {
                          
                                                                        var username=$('#school_username').val();
                                                                        alert(username);
                                                                        $.ajax({
                                                                            type: 'POST',
                                                                            url: '<?= url('join_now_request') ?>',
                                                                            data: {name: $('#name').val(), email: $('#email').val(), school_id: $('#school_name').val(), school_level: $('input[name="classlevel"]:checked').serialize(), title: $('#title').val(), phone: $('#phone').val(), username: username, country_id: $('#country_select').val()},
                                                                            dataType: 'JSON',
                                                                            success: function (data) {

                                                                                console.log('SUCCESS: ' + data);
                                                                                if (data.status == 'success') {
                                                                                    window.location.href = 'https://' + username + '.shulesoft.africa/install/index';
                                                                                 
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
                                                                    
                                                                });

                                        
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