@extends('website.layout')<br><br>

@section('content')

<style>
    :root {
        --primary: #19B99A;
        --primary-dark: #17A589;
        --light: #FFFFFF;
        --dark: #333333;
        --border-radius: 8px;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    .card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--box-shadow);
        margin: 2rem 0;
        transition: var(--transition);
        background-color: var(--light);
    }

    .card:hover {
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        padding: 2rem;
        border-bottom: none;
        color: var(--light);
    }

    .card-header h2 {
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
    }

    .card-body {
        background-color: var(--light);
        padding: 2.5rem;
    }

    h3, h4 {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 0.5rem;
    }

    .form-control {
        border: 2px solid #e2e8f0;
        border-radius: var(--border-radius);
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: var(--transition);
        background-color: var(--light);
        color: var(--dark);
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(25, 185, 154, 0.25);
        background-color: var(--light);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    label {
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: var(--dark);
    }

    .inline-input-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border: none;
        border-radius: var(--border-radius);
        padding: 0.75rem 2rem;
        font-weight: 600;
        font-size: 1.1rem;
        transition: var(--transition);
        box-shadow: 0 4px 6px rgba(25, 185, 154, 0.2);
        color: var(--light);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(25, 185, 154, 0.3);
        color: var(--light);
    }

    .form-section {
        background-color: var(--light);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin-bottom: 2rem;
        border-left: 4px solid var(--primary);
    }

    .agreement-text {
        font-size: 1.1rem;
        line-height: 1.7;
        background-color: var(--light);
        padding: 1.5rem;
        border-radius: var(--border-radius);
        border-left: 4px solid var(--primary);
        color: var(--dark);
    }

    .stamp-placeholder {
        border: 2px dashed #e2e8f0;
        padding: 2rem;
        text-align: center;
        background-color: var(--light);
        margin-top: 1rem;
        border-radius: var(--border-radius);
        color: var(--dark);
    }

    .toggle-switch input[type="checkbox"] {
        width: 40px;
        height: 20px;
        background: #e2e8f0;
        position: relative;
        border-radius: 20px;
        appearance: none;
        cursor: pointer;
        transition: var(--transition);
    }

    .toggle-switch input[type="checkbox"]:checked {
        background: var(--primary);
    }

    .toggle-switch input[type="checkbox"]::before {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        top: 2px;
        left: 2px;
        background: var(--light);
        transition: var(--transition);
    }

    .toggle-switch input[type="checkbox"]:checked::before {
        left: 22px;
    }

    .toggle-switch label {
        margin-left: 0.5rem;
        font-weight: 600;
        color: var(--dark);
    }

    .file-upload-button {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background-color: #f8f9fa;
        border: 2px dashed #e2e8f0;
        border-radius: var(--border-radius);
        text-align: center;
        width: 100%;
        transition: var(--transition);
        color: var(--dark);
    }

    .file-upload-wrapper:hover .file-upload-button {
        background-color: #f0f8ff;
        border-color: var(--primary);
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem;
        }
        
        .card-header h2 {
            font-size: 1.5rem;
        }
        
        .inline-input-group {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .inline-input-group .form-control {
            width: 100%;
            margin: 0.25rem 0;
        }
    }
</style>

<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="card-header text-center">
            <h2>Universal Control Number (UCN) Application Form</h2>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #d4edda; border-color: #19B99A; color: #155724;">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: #f8d7da; border-color: #dc3545; color: #721c24;">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: #f8d7da; border-color: #dc3545; color: #721c24;">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('universal') }}" method="POST" class="p-4" enctype="multipart/form-data" id="ucnForm">
                @csrf
                
                <div class="form-section">
                    <h3>Agreement</h3>
                    <div class="agreement-text">
                        <p>
                            I accept <input type="text" name="organization_name" class="form-control d-inline-block" style="width: 200px;" required value="{{ old('organization_name') }}"> 
                            to use ShuleSoft for electronic payment integration on this day of 
                            <span class="inline-input-group">
                                <input type="text" name="day" class="form-control" placeholder="DD" style="width: 70px;" required value="{{ old('day') }}">
                                <span>/</span>
                                <input type="text" name="month" class="form-control" placeholder="MM" style="width: 70px;" required value="{{ old('month') }}">
                                <span>/</span>
                                <input type="text" name="year" class="form-control" placeholder="YYYY" style="width: 90px;" required value="{{ old('year') }}">
                            </span>.
                        </p>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Terms of Services</h4>
                    <ol style="color: var(--dark);">
                        <li>ShuleSoft Limited to provide ShuleSoft Services to the client which is integrated with Bank of Tanzania (BOT) TIPs service to accept Electronic Payments Via Eco Bank.</li>
                        <li>Client agrees that this is an addendum of the main contract of services, and this agreement will be void if the main contract is not functional.</li>
                        <li>The client agrees to provide including copy of your NIDA ID or driver's licenses from Signatory's to facilitate this integration.</li>
                        <li>The client agrees to accept variable payment amounts to their designated account.</li>
                    </ol>
                </div>

                <div class="form-section" id="directorSection">
                    <div class="d-flex align-items-center mb-3">
                        <h4 class="me-3" style="color: var(--dark);">For Director or Equivalent Only</h4>
                        <div class="toggle-switch">
                            <input type="checkbox" id="directorToggle" name="director_enabled">
                            <label for="directorToggle"><i class="fas fa-toggle-on me-1" style="color: var(--primary);"></i> Enable</label>
                        </div>
                    </div>
                    <p class="agreement-text">
                        I hereby acknowledge and agree on behalf of my organisation to abide by all the terms of service for ShuleSoft Limited services of electronic payment during the course of these operations. I also acknowledge that I am the authorised person responsible for managing all collections from any bank and MNOs, accessing the internet banking portal to view the total collected amounts, and transferring the funds to the school bank account at any time.
                    </p>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="form-control director-input" value="{{ old('full_name') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Designation</label>
                            <input type="text" name="designation" class="form-control director-input" value="{{ old('designation') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Telephone Number</label>
                            <input type="tel" name="telephone" class="form-control director-input" value="{{ old('telephone') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control director-input" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Signature</label>
                            <input type="text" name="signature" class="form-control director-input" value="{{ old('signature') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control director-input" value="{{ old('date') }}">
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Official Stamp</label>
                            <div class="stamp-placeholder">
                                Please place your official stamp here in the printed document
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Security and Unauthorized Access</h4>
                    <ol style="color: var(--dark);">
                        <li>The Customer agrees to implement and maintain appropriate security measures to protect against unauthorized access to the ShuleSoft system. This includes the use of strong passwords, multi-factor authentication, and regular system audits.</li>
                        <li>The Customer agrees to implement and maintain appropriate security measures to protect against unauthorized access to the ShuleSoft system. This includes the use of strong passwords, multi-factor authentication, and regular system audits.</li>
                        <li>In the event of a suspected security breach, the Customer must notify ShuleSoft immediately. ShuleSoft reserves the right to suspend access to the system if a security breach is suspected or confirmed.</li>
                        <li>ShuleSoft and the Customer agree to comply with all applicable Tanzanian data protection laws, including the Cybercrimes Act and any other relevant legislation.</li>
                        <li>ShuleSoft will implement appropriate technical and organizational measures to protect personal data against unauthorized access, loss, or destruction. The Customer agrees to handle all personal data in accordance with the same standards.</li>
                        <li>The Customer acknowledges that Tanzanian laws and regulations may change over time. ShuleSoft will make reasonable efforts to update the Customer on any significant changes that may affect this agreement. The Customer agrees to comply with any new legal requirements as they come into effect.</li>
                    </ol>
                </div>

                <div class="form-section">
                    <h4>Attachments</h4>
                    <p style="color: var(--dark);">To finalize this agreement, please provide the following documents:</p>
                    <ul style="color: var(--dark);">
                        <li>ID Cards: Copies of the NIDA cards or driver's licenses of authorized signatories for your school.</li>
                    </ul>
                    <div class="form-group">
                        <label>Upload ID Documents (PDF/Image)</label>
                        <div class="file-upload-wrapper">
                            <div class="file-upload-button">
                                <i class="fas fa-cloud-upload-alt" style="color: var(--primary);"></i> Choose Files
                            </div>
                            <input type="file" name="id_documents[]" class="form-control-file" accept=".pdf,.jpg,.png" required multiple>
                        </div>
                        <small class="form-text" style="color: #666;">You can select multiple files. Accepted formats: PDF, JPG, PNG</small>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Application of Main Contract Terms</h4>
                    <ol style="color: var(--dark);">
                        <li>This contract is subject to the terms and conditions of the main contract between the Parties, including but not limited to clauses related to service availability, confidentiality, dispute resolution, force majeure, notices, security, and intellectual property. The main contract terms shall be incorporated into and form an integral part of this contract as if they were expressly set forth herein.</li>
                        <li>Conflicts and Inconsistencies: In the event of any conflict or inconsistency between the terms of this contract and the main contract, the terms of the main contract shall prevail, except where this contract specifically provides otherwise.</li>
                        <li>Acknowledgment: By entering into this contract, the Customer acknowledges and agrees to the applicability of the main contract terms as described in this clause.</li>
                    </ol>
                </div>

                <div class="form-section">
                    <h4>School Fee Loan Acknowledgment</h4>
                    <p class="agreement-text">
                        I acknowledge and agree on behalf of my organization that all school fees will be paid exclusively through the Universal Control Number (UCN) provided when a school fee loan is obtained. This condition applies only to those receiving a loan, and I agree to inform and enforce this policy with all relevant parents and guardians.
                    </p>
                </div>

                <div class="form-section">
                    <h4>Attestation</h4>
                    <div class="agreement-text">
                        <p>
                            I, <input type="text" name="attestation_name" class="form-control d-inline-block" style="width: 200px;" required value="{{ old('attestation_name') }}">, 
                            For and on behalf of <input type="text" name="attestation_organization" class="form-control d-inline-block" style="width: 200px;" required value="{{ old('attestation_organization') }}"> 
                            (Hereinafter Customer), hereby acknowledge that I have read, understood, and agree to be bound by these Terms and Conditions. I further agree to comply with all applicable laws and regulations while using the services provided.
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Signature</label>
                            <input type="text" name="attestation_signature" class="form-control" required value="{{ old('attestation_signature') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Qualification</label>
                            <input type="text" name="attestation_qualification" class="form-control" required value="{{ old('attestation_qualification') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Date</label>
                            <input type="date" name="attestation_date" class="form-control" required value="{{ old('attestation_date') }}">
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-primary btn-lg me-3" id="submitBtn">
                        Submit Application
                    </button>
                    <!-- Existing Submit Button Above, Now with Spacing for New Button Below -->
                </div>

                <!-- Centered Upload Button at Bottom -->
                <div class="text-center mt-4">
                    <a href="{{ route('pdf.creates') }}" class="btn btn-lg fw-bold text-white border-0 py-3 px-5" 
                       style="background: linear-gradient(135deg, #19B99A, #17A589); transition: transform 0.3s ease; text-decoration: none;">
                        <i class="fas fa-upload me-2"></i>Click here to upload the form
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
    // Add file name display functionality
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
            const button = this.previousElementSibling;
            button.innerHTML = `<i class="fas fa-file me-2" style="color: #19B99A;"></i>${fileName}`;
            
            if (this.multiple && this.files.length > 1) {
                button.innerHTML = `<i class="fas fa-files me-2" style="color: #19B99A;"></i>${this.files.length} files selected`;
            }
        });
    });

    // Handle director section toggle
    const directorToggle = document.getElementById('directorToggle');
    const directorInputs = document.querySelectorAll('.director-input');
    
    function toggleDirectorInputs() {
        directorInputs.forEach(input => {
            input.disabled = !directorToggle.checked;
            if (!directorToggle.checked) {
                input.value = '';
            }
        });
    }

    directorToggle.checked = false;
    toggleDirectorInputs();

    directorToggle.addEventListener('change', toggleDirectorInputs);

    // Handle form submission
    document.getElementById('ucnForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';
    });

    // Auto-download PDF if success flag is set
    @if(session('download_pdf'))
        window.onload = function() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("generate.filled.pdf") }}';
            form.style.display = 'none';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            const formData = @json(session('form_data_for_pdf'));
            Object.keys(formData).forEach(key => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = formData[key] || '';
                form.appendChild(input);
            });
            
            document.body.appendChild(form);
            form.submit();
        };
    @endif
</script>

@endsection