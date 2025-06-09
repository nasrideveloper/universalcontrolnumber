@extends('website.layout')
@section('content')
    <main>

        <section class="slice slice-lg bg-section">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5>Report your school details</h5>
                        </div>
                        <div class="card-body">
                            <form id="parentRequestForm" action="{{ route('processParentRequest') }}" method="POST">
                                @csrf
                                <!-- Parent Information Card -->
                                <div class="form-group">
                                    <label>Parent Information *</label>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name">Parent Name *</label>
                                                        <input type="text" class="form-control" id="name"
                                                            name="parent_name" value="{{ old('parent_name') }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="email">Email</label>
                                                        <input type="email" class="form-control" id="email"
                                                            name="email" value="{{ old('email') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="phone">Phone *</label>
                                                        <input type="tel" class="form-control" id="phone"
                                                            name="phone" value="{{ old('phone', $phone) }}" required
                                                            @readonly(true)>
                                                        <small class="text-muted">Your encrypted phone: <span
                                                                id="encryptedPhone"></span></small>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="alt_phone">Alternative Phone</label>
                                                        <input type="tel" class="form-control" id="alt_phone"
                                                            name="alternative_phone" value="{{ old('alternative_phone') }}">
                                                        <div id="phoneValidationMessage"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- School Details Card -->
                                <!-- School Selection -->
                                <div class="form-group">
                                    <label>Select School *</label>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <select class="form-control select2" id="selectSchool"
                                                            name="selected_school">
                                                            <option value="">Search for your school...</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-check mt-2">
                                                        <input type="checkbox" class="form-check-input"
                                                            id="showManualEntry">
                                                        <label class="form-check-label" for="showManualEntry">Can't find
                                                            your school? Click here</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Manual School Entry (Hidden by default) -->
                                <div class="form-group" id="manualSchoolEntry" style="display: none;">
                                    <label>School Details *</label>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="school_name">School Name</label>
                                                        <input type="text" class="form-control" id="school_name"
                                                            name="school_name" value="{{ old('school_name') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="school_phone">School Phone</label>
                                                        <input type="tel" class="form-control" id="school_phone"
                                                            name="school_phone" value="{{ old('school_phone') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="school_email">School Email</label>
                                                        <input type="email" class="form-control" id="school_email"
                                                            name="school_email" value="{{ old('school_email') }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Student Information Card -->
                                <div class="form-group">
                                    <label>Student Information *</label>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="student_name">Student's Name *</label>
                                                        <input type="text" class="form-control" id="student_name"
                                                            name="student_name" value="{{ old('student_name') }}"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="student_class">Student's Class *</label>
                                                        <input type="text" class="form-control" id="student_class"
                                                            name="student_class" value="{{ old('student_class') }}"
                                                            required>
                                                        <input type="hidden" name="request_phone"
                                                            value="{{ $phone }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="relation">Relation *</label>
                                                        <select class="form-control" id="relation" name="relation"
                                                            required>
                                                            <option value="">Select Relation</option>
                                                            <option value="Father"
                                                                {{ old('relation') == 'Father' ? 'selected' : '' }}>Father
                                                            </option>
                                                            <option value="Mother"
                                                                {{ old('relation') == 'Mother' ? 'selected' : '' }}>Mother
                                                            </option>
                                                            <option value="Sister"
                                                                {{ old('relation') == 'Sister' ? 'selected' : '' }}>Sister
                                                            </option>
                                                            <option value="Brother"
                                                                {{ old('relation') == 'Brother' ? 'selected' : '' }}>
                                                                Brother</option>
                                                            <option value="Aunt"
                                                                {{ old('relation') == 'Aunt' ? 'selected' : '' }}>Aunt
                                                            </option>
                                                            <option value="Uncle"
                                                                {{ old('relation') == 'Uncle' ? 'selected' : '' }}>Uncle
                                                            </option>
                                                            <option value="Guardian"
                                                                {{ old('relation') == 'Guardian' ? 'selected' : '' }}>
                                                                Guardian</option>
                                                            <option value="Others"
                                                                {{ old('relation') == 'Others' ? 'selected' : '' }}>Others
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="comments">Comments</label>
                                                        <textarea class="form-control" id="comments" name="comments" rows="3">{{ old('comments') }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Submit Request</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <script>
            $(document).ready(function() {

                $('#showManualEntry').change(function() {
                    $('#manualSchoolEntry').toggle(this.checked);
                    if (this.checked) {
                        $('#selectSchool').prop('required', false);
                        $('#school_name, #school_phone').prop('required', true);
                    } else {
                        $('#selectSchool').prop('required', true);
                        $('#school_name, #school_phone').prop('required', false);
                    }
                });

                $('#selectSchool').select2({
                    placeholder: 'Search for your school...',
                    minimumInputLength: 2,
                    ajax: {
                        url: '{{ route('searchSchool') }}',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data.map(function(school) {
                                    return {
                                        id: school.id,
                                        text: school.name
                                    };
                                })
                            };
                        },
                        cache: true
                    }
                });
            });


        </script>
    </main>
@endsection
