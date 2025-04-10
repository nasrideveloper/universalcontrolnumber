@extends('website.layout')
@section('content')
    <main>

        <section class="slice slice-lg bg-section">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5>ShuleSoft Group Connect - Get Started</h5>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="name">Organization Name </label>
                                        <input type="text" class="form-control" name="name" id="name"
                                            placeholder="Enter organization name">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="email">Organization Email </label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="Enter organization email address">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="phone">Organization Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone"
                                            placeholder="Enter organization phone number">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="address">Address</label>
                                        <input type="text" class="form-control" id="address" name="address"
                                            placeholder="Enter organization address">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="country">Country</label>
                                        <select class="form-control select2" id="country" name="country"
                                            style="width:100% ">
                                            <option>select country</option>
                                            @forelse ($countries as $country)
                                                <option value="{{ $country->id }}">{{ $country->country }}</option>
                                            @empty
                                            @endforelse
                                            <!-- Add more countries as needed -->
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="region">Region</label>
                                        <select class="form-control select2" id="region" name="region"
                                            style="width:100% ">
                                            <!-- Add more regions as needed -->
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="address">Select School</label>
                                        <select class="form-control select2" id="selectSchool" style="width:100% ">
                                            <option>Select School</option>
                                            @forelse ($schools as $school)
                                                <option value="{{ $school->id }}">{{ $school->name }}</option>

                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table" id="schoolTable">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Phone</th>
                                                        <th>School Code</th>
                                                        <th>Action</th>
                                                        <th>Status</th>
                                                        <th>Remove</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary submitForm">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script>
            document.getElementById('name').addEventListener('input', function(e) {
                var sanitizedValue = e.target.value.replace(/[^a-zA-Z0-9\s]/g, '');
                e.target.value = sanitizedValue;
            });
            $(document).ready(function() {
                $('.select2').select2({});

                $('#selectSchool').on('change', function() {
                    var query = $(this).val();
                    $.ajax({
                        url: "{{ url('getClient') }}",
                        type: 'POST',
                        data: {
                            school_id: query
                        },
                        dataType: 'json',
                        success: function(data) {
                            $('#schoolTable tbody').append(`
                                <tr id="${data.id}">
                                    <td>${data.name}</td>
                                    <td>${data.email}</td>
                                    <td>${data.phone}</td>
                                    <td><input type="text" class="form-control school_code" required placeholder="Enter school code"></td>
                                    <td><button class="btn btn-sm btn-primary verify-code">Verify code</button></td>
                                    <td><span class="badge badge-warning code_status">Pending</span></td>
                                    <td>
                                        <input type="hidden" class="school_username" value="${data.username}">
                                        <input type="hidden" class="school_id" value="${data.id}">
                                    <button class="btn btn-sm btn-danger remove-school">Delete</button>

                                    </td>
                                </tr>
                            `);
                        }
                    });
                });
            });

            $(document).on('click', '.remove-school', function() {
                $(this).closest('tr').remove();
            });

            $(document).on('click', '.verify-code', function(e) {
                e.preventDefault();
                var schoolCode = $(this).closest('tr').find('.school_code').val();
                var schoolUsername = $(this).closest('tr').find('.school_username').val();
                var verifyButton = $(this);

                // Change button text and disable it
                verifyButton.text('Verifying...').prop('disabled', true);

                $.ajax({
                    url: "{{ url('verifySchoolCode') }}",
                    type: 'POST',
                    data: {
                        code: schoolCode,
                        username: schoolUsername
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            verifyButton.closest('tr').find('.code_status').removeClass(
                                    'badge badge-warning').removeClass('badge badge-danger')
                                .addClass('badge badge-success').text(response.message);
                        } else {
                            verifyButton.closest('tr').find('.code_status').removeClass('badge-success')
                                .removeClass('badge badge-warning')
                                .addClass('badge badge-danger').text(response.message);
                        }
                    },
                    error: function(error) {
                        verifyButton.closest('tr').find('.code_status').removeClass('badge-success')
                            .removeClass('badge badge-warning')
                            .addClass('badge badge-danger').text('Error');
                    },
                    complete: function() {
                        // Re-enable the button and restore the text
                        verifyButton.text('Verify code').prop('disabled', false);
                    }
                });
            });
            $(document).on('click', '.submitForm', function(e) {
                e.preventDefault();
                var name = $('input[name=name]').val();
                var email = $('input[name=email]').val();
                var phone = $('input[name=phone]').val();
                var address = $('input[name=address]').val();
                var country = $('input[name=country]').val();
                var region = $('input[name=region]').val();

                // Check if all schools are verified
                var allVerified = true;
                $('#schoolTable tbody tr').each(function() {
                    var status = $(this).find('.code_status').text();
                    if (status !== 'Code Verified') {
                        allVerified = false;
                        return false; // Exit the loop if any school is not verified
                    }
                });

                if (!allVerified) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Please verify all schools before submitting!',
                    });
                    return false; // Prevent form submission
                }

                var schools = [];
                $('#schoolTable tbody tr').each(function() {
                    var school = {
                        code: $(this).find('.school_code').val(),
                        username: $(this).find('.school_username').val(),
                        school_id: $(this).find('.school_id').val()
                    };
                    schools.push(school);
                });

                $.ajax({
                    url: "{{ url('processRequest') }}",
                    type: 'POST',
                    data: {
                        name: name,
                        email: email,
                        phone: phone,
                        address: address,
                        country: country,
                        region: region,
                        schools: schools
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                            }).then((result) => {

                                window.location.href = "{{ url('group_connect') }}";

                            });
                        } else if (response.status == 'error') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message,
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message,
                            });
                        }
                    },
                    error: function(error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'An error occurred. Please try again later.',
                        });
                    }
                });
            });
            $('#country').change(function() {
                var val = $(this).val();

                $.ajax({
                    method: 'post',
                    url: "{{ url('getRegions') }}",
                    data: {
                        country_id: val
                    },
                    dataType: 'html',
                    success: function(data) {
                        $('#region').html(data);
                    }
                });
            });
        </script>
    </main>
@endsection
