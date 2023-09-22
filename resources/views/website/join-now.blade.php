@extends('website.layout')
@section('content')
    <main>

        <style>
            label.error {
                color: #dc3545;
                font-size: 14px;
            }
        </style>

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
                                                <h5 class="text-white mb-0">Please fill the form below to get ShuleSoft at
                                                    your school</h5>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div id="new_onboard_school" style="display: none">
                            <form id="add_school" name="add_school" method="POST" action="{{ url('add_new_school') }}">
                                @csrf
                                <div class="page-inner-header mb-4">
                                    <h5 class="mb-1 text-uppercase"><b>To be filled by school key management only</b></h5>
                                    <p class="text-muted mb-0">You MUST be in the highest position to make a decision for
                                        this software to be used in your school.</p>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-10">
                                        <h3 class="text-center mb-5"><strong>Register Your School</strong></h3>
                                    </div>
                                    <div class="col-sm-2">
                                        <a class="btn btn-sm btn-primary float-right btn-icon text-white" id="go-back">Go back</a>
                                    </div>
                                </div>
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group-lg">
                                                <div id="tz_schools">
                                                    <label class="form-control-label">School Name</label>
                                                    <input type="text" class="form-control" name="school_name"
                                                        id="new_school_name" aria-describedby="School" id="school_name"
                                                        placeholder="Enter School Name">
                                                    <small id="School" class="form-text text-muted">As Registered by
                                                        Government
                                                        Agencies</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label">School Registration Number</label>
                                                <input type="text" name="registration_number" class="form-control"
                                                    id="Registration" aria-describedby="Registration"
                                                    placeholder="Enter Registration">
                                                <small id="emailHelp" class="form-text text-muted">As Registered by
                                                    Government
                                                    Agencies</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group-lg">
                                                <label class="form-control-label" for="Level">Level</label>
                                                <select class="form-control" name="level"
                                                    title="Select your School level">
                                                    <option>Nursery</option>
                                                    <option>Primary</option>
                                                    <option>Secondary</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label" for="Location">Location</label>
                                                <select class="form-control" name="location" data-live-search="true"
                                                    data-size="3" title="Enter your location">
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
                                                <small>Ward -District -Region</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group-lg">
                                                <label class="form-control-label" for="Ownership">Ownership</label>
                                                <select class="form-control select2" name="ownership" id="ownership"
                                                    title="Select your location">
                                                    <option>Government</option>
                                                    <option>Private -Personal/company Ownership</option>
                                                    <option>Private -Church Ownership</option>
                                                    <option>Private -Islamic School</option>
                                                    <option>Private -Association/group Ownership</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label">Average Number of Student</label>
                                                <input type="text" name="estimated_students" id="estimated_students"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label class="form-control-label">School's Key Contact Person
                                                    Designation</label>
                                                <select class="form-control" id="title" name="title"
                                                    title="Select your title">
                                                    <option value="Director" class="form-control">Director</option>
                                                    <option value="School Manager" class="form-control">School Manager
                                                    </option>
                                                    <option value="Head Teacher" class="form-control">Head Teacher
                                                    </option>
                                                    <option value="Academic Teacher" class="form-control">Academic Teacher
                                                    </option>
                                                    <option value="Accountant" class="form-control">Accountant</option>
                                                    <option value="IT Person" class="form-control">IT Person</option>
                                                </select>
                                                <div class="mt-2"><small>You should be an authorized decision-maker within
                                                        a
                                                        school to approve
                                                        requests.</small></div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label">School's Key Contact Person</label>
                                                <input class="form-control" type="text" name="name" id="name"
                                                    placeholder="Full Name">
                                            </div>

                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label class="form-control-label">Telephone/Mobile Number</label>
                                                <input class="form-control" name="phone" type="text" id="phone"
                                                    placeholder="Start with country code">
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group" id="tz_banks">
                                                <label class="form-control-label">List all Banks the school is working
                                                    with</label>
                                                <select class="form-control selectpicker" id="bank_accounts"
                                                    name="bank_accounts[]" multiple data-live-search="true"
                                                    title="Select your banks" data-size="3">
                                                    <?php
                                                    $banks = DB::table('constant.refer_banks')
                                                        ->orderBy('name', 'asc')
                                                        ->get();
                                                    foreach ($banks as $bank) {
                                                        echo '<option value="' . $bank->name . '" class="form-control">' . $bank->name . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row mb-2">
                                        <label class="col-md-4 col-form-label form-control-label">Does the school have
                                            Internet Banking facility</label>
                                        <div class="form-check form-check-inline">
                                            <label class="form-check-label ml-3" for="inlineRadio1">Yes</label>
                                            <input class="form-check-input ml-2" type="radio" name="internet_banking"
                                                id="inlineRadio1" value="1">
                                        </div>
                                        <div class="form-check form-check-inline ml-3">
                                            <label class="form-check-label" for="inlineRadio2">No</label>
                                            <input class="form-check-input ml-2" type="radio" checked
                                                name="internet_banking" id="inlineRadio2" value="0">
                                        </div>
                                    </div>



                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="form-control-label">Why you need to join ShuleSoft?</label>
                                                <div class="form-floating">
                                                    <textarea class="form-control" placeholder="Leave your reason here" name="note" id="form-control-label"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pt-5 delimiter-top">
                                        <div class="row">
                                            <div class="col-md-12 mb-4">
                                                <div class="form-group">
                                                    <h5 class="mt-4 mb-3"><b class="text-uppercase">Select shulesoft plan
                                                            <span class="text-capitalize">(tick modules you
                                                                want)</span></b>
                                                    </h5>
                                                    .<div class="table-responsive">
                                                        <table class="table table-hover table-bordered border-success">
                                                            <thead>
                                                                <tr>
                                                                    <th></th>
                                                                    <?php
                                                                    $modules = DB::table('admin.client_modules')->get();
                                                                    foreach ($modules as $module) {
                                                                        echo '<th scope="col">' . $module->name . '</th>';
                                                                    }
                                                                    ?>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="table-group-divider">
                                                                <?php
                                                                $packages = DB::table('admin.packages')->get();
                                                                ?>
                                                                @foreach ($packages as $package)
                                                                    <tr>
                                                                        <th scope="row">{{ $package->name }}</th>
                                                                        @foreach ($modules as $module)
                                                                            <td><input type="radio" required
                                                                                    name="{{ $module->name }}"
                                                                                    value="{{ $package->id }},{{ $module->id }}">
                                                                            </td>
                                                                        @endforeach
                                                                    </tr>
                                                                @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-12" id="school_levels">
                                            <div class="form-group p-4 border rounded">
                                                <label class="form-control-label">Account Name</label>
                                                <div class="row">
                                                    <div class="col-lg-2"> <b style="font-size: 2.4em;"> https://</b>
                                                    </div>
                                                    <div id="col-lg-6">
                                                        <input style="max-width: 13em; resize: none;border:none"
                                                            class="form-control " id="school_username" name="username"
                                                            type="text" placeholder="school name" value=""
                                                            onkeyup="validateForm()">

                                                    </div>
                                                    <div id="col-lg-4">
                                                        <b style="font-size: 2.4em;">.shulesoft.africa</b>
                                                    </div>
                                                </div>
                                                <small style="max-width: 13em;" id="username_message_reply"></small>
                                            </div>
                                            <hr>

                                        </div>
                                    </div>

                                    <div class="pt-2">
                                        <br />
                                        <p><input type="checkbox" value="1" name="accept" /> I Accept <a
                                                href="<?= url('/privacy') ?>" target="_blank">Terms and Conditions</a></p>


                                        <div class="col-sm-4">
                                            <button type="submit" class="btn btn-sm btn-primary btn-block btn-icon">Send
                                                details</button>
                                        </div>
                                        <span class="btn-inner--icon" hidden id="spinner"><i
                                                class="fas fa-spinner"></i></span>
                                    </div>

                                </div>



                            </form>
                        </div>


                        <div id="school_reg_form">
                            <form id="join-now-request-form" method="post" action="{{ url('join_now_request') }}"
                                name="join-now-request-form">
                                @csrf
                                <!-- General -->

                                <div class="page-inner-header mb-4">
                                    <h5 class="mb-1 text-uppercase"><b>To be filled by school key management only</b></h5>

                                    <p class="text-muted mb-0">You MUST be in the highest position to make a decision for
                                        this software to be used in your school.</p>

                                </div>


                                <div class="row mt-2">
                                    <label class="col-md-4 col-form-label form-control-label">Please Select Your Country of
                                        Residence</label>
                                    <div class="form-group col-md-8">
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
                                <div class="row mb-2">
                                    <label class="col-md-4 col-form-label form-control-label">
                                        Are you associated with multiple schools or educational institutions? <br>
                                    </label>
                                    <div class="form-check form-check-inline">
                                        <label class="form-check-label ml-3" for="inlineRadio100">Yes</label>
                                        <input class="form-check-input ml-2" type="radio" name="multiple_school"
                                            id="inlineRadio100" value="1">
                                    </div>
                                    <div class="form-check form-check-inline ml-3">
                                        <label class="form-check-label" for="inlineRadio200">No</label>
                                        <input class="form-check-input ml-2" type="radio" name="multiple_school"
                                            id="inlineRadio200" value="0" checked>
                                    </div>

                                    <div class="form-check form-check-inline ml-3 mb-3" id="additionalInfo"
                                        style="display: none">
                                        <label class="form-check-label text-primary" for="inlineRadio2000">
                                            If you choose yes, you must fill out the information for each school you add
                                            below.
                                        </label>

                                    </div>

                                </div>

                                <div id="schoolInfoContainer" class="pt-5 delimiter-top">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group-lg">
                                                <div id="tz_schools">
                                                    <label class="form-control-label">School Name</label>
                                                    <select class="form-control" name="school_id[]" id="school_name"
                                                        data-live-search="true" title="Enter your School Name..."
                                                        data-size="3">
                                                        <?php
                                                        $sql = "SELECT a.id,upper(a.name)|| ' '||upper(a.type)||' - '||upper(d.name) as name FROM admin.schools a
                                                                                                                                                                                                                                                                                                                                                left join admin.wards b on a.ward_id=b.id join admin.districts c on c.id=b.district_id join admin.regions d
                                                                                                                                                                                                                                                                                                                                                on d.id=c.region_id";
                                                        $schools = DB::select($sql);
                                                        foreach ($schools as $school) {
                                                            echo '<option value="' . $school->id . '">' . $school->name . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="mt-2"><a href="#" id="new_school_reg">If your
                                                            school is not available,
                                                            click here to add</a></div>
                                                </div>
                                                {{-- not tanzania --}}
                                                <div id="not_tz_schools" style="display: none">
                                                    <label class="form-control-label">School Name</label>
                                                    <input class="form-control" name="foreign_school[]" required
                                                        type="text" id="foreign_school"
                                                        placeholder="Enter your School name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label">School Registration Number</label>
                                                <input class="form-control" name="registration_number[]" type="text"
                                                    id="registration_number"
                                                    placeholder="Enter School's Registration number">
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row mt-2">
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label class="form-control-label">Average Number of Student</label>
                                                <input type="text" name="estimated_students[]" id="estimated_students"
                                                    class="form-control">
                                            </div>

                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label">School Email Address</label>
                                                <input class="form-control" type="email" name="email[]" id="email"
                                                    placeholder="e.g name@shulesoft.africa">
                                                <small class="form-text text-muted mt-2">Only active school email
                                                    address.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="schoolInfoWrapper"></div>

                                <div class="row delimiter-top pt-5" style="display: none" id="addButton">
                                    <div class="col-sm-12 mt-2 mb-3">
                                        <button type="button" id="addSchoolButton"
                                            class="btn btn-sm btn-primary float-right">
                                            <i class="fas fa-plus"></i> Add another school
                                        </button>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label class="form-control-label">School's Key Contact Person
                                                Designation</label>
                                            <select class="form-control" id="title" name="title"
                                                title="Select your title">
                                                <option value="Director" class="form-control">Director</option>
                                                <option value="School Manager" class="form-control">School Manager
                                                </option>
                                                <option value="Head Teacher" class="form-control">Head Teacher
                                                </option>
                                                <option value="Academic Teacher" class="form-control">Academic Teacher
                                                </option>
                                                <option value="Accountant" class="form-control">Accountant</option>
                                                <option value="IT Person" class="form-control">IT Person</option>
                                            </select>
                                            <div class="mt-2"><small>You should be an authorized decision-maker within a
                                                    school to approve
                                                    requests.</small></div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="form-control-label">School's Key Contact Person</label>
                                            <input class="form-control" type="text" name="name" id="name"
                                                placeholder="Full Name">
                                        </div>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label class="form-control-label">Telephone/Mobile Number</label>
                                            <input class="form-control" name="phone" type="text" id="phone"
                                                placeholder="Start with country code">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group" id="tz_banks">
                                            <label class="form-control-label">List all Banks the school is working
                                                with</label>
                                            <select class="form-control selectpicker" id="bank_accounts"
                                                name="bank_accounts[]" multiple data-live-search="true"
                                                title="Select your banks" data-size="3">
                                                <?php
                                                $banks = DB::table('constant.refer_banks')
                                                    ->orderBy('name', 'asc')
                                                    ->get();
                                                foreach ($banks as $bank) {
                                                    echo '<option value="' . $bank->name . '" class="form-control">' . $bank->name . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group" style="display: none" id="foreign_banks">
                                            <label class="form-control-label">List all Banks that your school is
                                                working
                                                with in your country</label>
                                            <input class="form-control" type="text" required
                                                name="foreign_bank_accounts" placeholder="e.g xyz, abc">
                                        </div>
                                    </div>

                                </div>

                                <div class="row mb-2">
                                    <label class="col-md-4 col-form-label form-control-label">Does the school have
                                        Internet Banking facility</label>
                                    <div class="form-check form-check-inline">
                                        <label class="form-check-label ml-3" for="inlineRadio1">Yes</label>
                                        <input class="form-check-input ml-2" type="radio" name="internet_banking"
                                            id="inlineRadio1" value="1">
                                    </div>
                                    <div class="form-check form-check-inline ml-3">
                                        <label class="form-check-label" for="inlineRadio2">No</label>
                                        <input class="form-check-input ml-2" type="radio" checked
                                            name="internet_banking" id="inlineRadio2" value="0">
                                    </div>
                                </div>



                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-control-label">Why you need to join ShuleSoft?</label>
                                            <div class="form-floating">
                                                <textarea class="form-control" placeholder="Leave your reason here" name="note" id="form-control-label"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- Address -->
                                <div class="pt-5 delimiter-top">
                                    <div class="row">
                                        <div class="col-md-12 mb-4">
                                            <div class="form-group">
                                                <h5 class="mt-4 mb-3"><b class="text-uppercase">Select shulesoft plan
                                                        <span class="text-capitalize">(tick modules you want)</span></b>
                                                </h5>
                                                .<div class="table-responsive">
                                                    <table class="table table-hover table-bordered border-success">
                                                        <thead>
                                                            <tr>
                                                                <th></th>
                                                                <?php
                                                                $modules = DB::table('admin.client_modules')->get();
                                                                foreach ($modules as $module) {
                                                                    echo '<th scope="col">' . $module->name . '</th>';
                                                                }
                                                                ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-group-divider">
                                                            <?php
                                                            $packages = DB::table('admin.packages')->get();
                                                            ?>
                                                            @foreach ($packages as $package)
                                                                <tr>
                                                                    <th scope="row">{{ $package->name }}</th>
                                                                    @foreach ($modules as $module)
                                                                        <td><input type="radio" required
                                                                                name="{{ $module->name }}"
                                                                                value="{{ $package->id }},{{ $module->id }}">
                                                                        </td>
                                                                    @endforeach
                                                                </tr>
                                                            @endforeach

                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="media align-items-center" id="country_status"
                                                style="display: none">
                                                <div class="media-body alert alert-warning">
                                                    <br />

                                                    <h5 class="">You need ShuleSoft to operate in <span
                                                            id="country_name"></span> ?</h5>
                                                    <span class="">Thanks for your interest <br />
                                                        We want to provide a customized solution for your country as well.
                                                        <a href="https://docs.google.com/forms/d/e/1FAIpQLSf371gfwuyYt3vxM2MRxOx_Iya-9-NEJQJCcqiTEKvz-gQT-w/viewform"
                                                            target="_blank">Kindly click here, </a> to assist us extending
                                                        this solution to your country as well :) </span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <input hidden name="form-type" value="join-now-request">

                                <div class="alert alert-success alert-shadow alert-dismissible fade show" hidden
                                    id="success_alert" role="alert">
                                    <strong>There you are</strong> Your message has been received by ShuleSoft.
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="alert alert-danger alert-shadow alert-dismissible fade show" hidden
                                    id="error_alert" role="alert">
                                    <strong>Something's wrong</strong> Sorry, your message couldn't be sent.
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="alert alert-warning alert-shadow alert-dismissible fade" id="warning_alert"
                                    hidden role="alert">
                                    <strong>Oops!</strong> Looks like you have not filled all the fields above, please give
                                    us all the details and we'll be more than happy to help you, thanks!
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="row">
                                    <div class="col-md-12" id="school_levels">
                                        <div class="form-group p-4 border rounded">
                                            <label class="form-control-label">Account Name</label>
                                            <div class="row">
                                                <div class="col-lg-2"> <b style="font-size: 2.4em;"> https://</b> </div>
                                                <div id="col-lg-6">
                                                    <input style="max-width: 13em; resize: none;border:none"
                                                        class="form-control " id="school_username" name="username"
                                                        type="text" placeholder="school name" value=""
                                                        onkeyup="validateForm()">

                                                </div>
                                                <div id="col-lg-4">
                                                    <b style="font-size: 2.4em;">.shulesoft.africa</b>
                                                </div>
                                            </div>
                                            <small style="max-width: 13em;" id="username_message_reply"></small>
                                        </div>
                                        <hr>

                                    </div>
                                </div>

                                <div class="pt-2">
                                    <br />
                                    <p><input type="checkbox" value="1" name="accept" /> I Accept <a
                                            href="<?= url('/privacy') ?>" target="_blank">Terms and Conditions</a></p>

                                    <?= csrf_field() ?>
                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-sm btn-primary btn-block btn-icon">Send
                                            details</button>
                                    </div>
                                    <span class="btn-inner--icon" hidden id="spinner"><i
                                            class="fas fa-spinner"></i></span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>




    {{-- <link rel="stylesheet" href="https://select2.github.io/select2/select2-3.5.2/select2.css">
    <script type="text/javascript" src="https://www.shulesoft.co/public/select2/select2.js"></script> --}}
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>

    <!--<script src="https://demo.shulesoft.africa/public/assets/js/app.js"></script>-->


    <script>
        $(document).ready(function() {
            $('input[name="multiple_school"]').change(function() {
                if ($(this).val() == '1') {
                    $('#additionalInfo').show();
                    $('#addButton').show();
                } else {
                    $('#additionalInfo').hide();
                    $('#addButton').hide();

                }
            });

            $('#new_school_reg').click(function() {
                $('#new_onboard_school').show();
                $('#school_reg_form').hide();
            });

            $('#go-back').click(function() {
                $('#new_onboard_school').hide();
                $('#school_reg_form').show();
            });
        });

        $(document).ready(function() {

            $('select').selectpicker();

            function addSchool() {
                var removeButton = $('<button>')
                    .addClass('btn btn-danger btn-sm mt-2 float-right')
                    .text('Remove this school')
                    .click(function() {
                        $('#schoolInfoWrapper').remove();
                    });
                var new_school = `
                <div class="pt-5 delimiter-top">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group-lg">
                                                <div id="tz_schools">
                                                    <label class="form-control-label">School Name</label>
                                                    <select class="form-control school_name" name="school_id[]"
                                                        data-live-search="true" title="Enter your School Name..."
                                                        data-size="3">
                                                        <?php
                                                        $sql = "SELECT a.id,upper(a.name)|| ' '||upper(a.type)||' - '||upper(d.name) as name FROM admin.schools a
                                                                                                                                                                                                                                                                                                                                                left join admin.wards b on a.ward_id=b.id join admin.districts c on c.id=b.district_id join admin.regions d
                                                                                                                                                                                                                                                                                                                                                on d.id=c.region_id";
                                                        $schools = DB::select($sql);
                                                        foreach ($schools as $school) {
                                                            echo '<option value="' . $school->id . '">' . $school->name . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="mt-2"><a href="#" data-toggle="modal"
                                                            data-target="#exampleModal">If your school is not available,
                                                            click here to add</a></div>
                                                </div>
                                                {{-- not tanzania --}}
                                                <div id="not_tz_schools" style="display: none">
                                                    <label class="form-control-label">School Name</label>
                                                    <input class="form-control" name="foreign_school[]" required
                                                        type="text" id="foreign_school"
                                                        placeholder="Enter your School name">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label">School Registration Number</label>
                                                <input class="form-control" name="registration_number[]" type="text"
                                                    id="registration_number"
                                                    placeholder="Enter School's Registration number">
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row mt-2">
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label class="form-control-label">Average Number of Student</label>
                                                <input type="text" name="estimated_students[]" id="estimated_students"
                                                    class="form-control">
                                            </div>

                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label">School Email Address</label>
                                                <input class="form-control" type="email" name="email[]" id="email"
                                                    placeholder="e.g name@shulesoft.africa">
                                                <small class="form-text text-muted mt-2">Only active school email
                                                    address.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                `;
                $('#schoolInfoWrapper').append(new_school);
                $('#schoolInfoWrapper').append(removeButton);
            }


            $('#addSchoolButton').click(function() {
                if ($('#schoolInfoContainer').find('select, input').valid()) {
                    addSchool();

                }
            });
        });

        function check_school() {
            var school_id = $('#school_name').val();
            $.ajax({
                type: 'GET',
                url: "<?= url('check_school') ?>",
                data: "school_id=" + school_id,
                dataType: "html",
                success: function(data) {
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


        $('#country_select').change(function() {
            var id = $(this).val();
            var name = $('#cv' + id).text();
            if (id !== '1') {
                $('#country_name').html(name);
                $('#tz_schools').hide();
                $('#not_tz_schools').show();
                $('#foreign_banks').show();
                $('#tz_banks').hide();

            } else {
                $('#tz_schools').show();
                $('#not_tz_schools').hide();
                $('#tz_banks').show();
                $('#foreign_banks').hide();

            }
        });

        $("#school_name").change(function() {
            var school = $(this).val();
            $.ajax({

                type: 'GET',
                url: '<?= url('get_username') ?>',
                data: {
                    school: school
                },
                success: function(data) {
                    $('#school_username').val(data);
                }
            });
        });
    </script>
@endsection
