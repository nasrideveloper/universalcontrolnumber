@extends('website.layout')<br><br>

@section('content')

<div class="container-fluid bg-white py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-5">
                <h1 class="display-5 fw-bold mb-3" style="color: #333333;">Choose Your Form Completion Method</h1>
                <p class="lead" style="color: #333333;">Select the option that works best for you</p>
            </div>
        </div>

        <!-- Two Cards Row -->
        <div class="row justify-content-center g-4 mb-5">
            <!-- Download Form Card -->
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow h-100" style="transition: transform 0.3s ease;">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 80px; height: 80px; background: linear-gradient(135deg, #19B99A, #17A589);">
                                <i class="fas fa-download fa-2x text-white"></i>
                            </div>
                        </div>
                        <h3 class="h4 fw-bold mb-3" style="color: #333333;">Download the Form</h3>
                        <p class="mb-4" style="color: #333333;">
                            Download the complete form package and fill out your information at your convenience. 
                            Perfect for when you need more time or prefer working offline.
                        </p>
                        <div class="feature-list text-start mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-check-circle me-2" style="color: #19B99A;"></i>
                                <span style="color: #333333; font-size: 0.875rem;">Work at your own pace</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-check-circle me-2" style="color: #19B99A;"></i>
                                <span style="color: #333333; font-size: 0.875rem;">No internet required after download</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle me-2" style="color: #19B99A;"></i>
                                <span style="color: #333333; font-size: 0.875rem;">Save and continue later</span>
                            </div>
                        </div>
                        <button class="btn btn-lg w-100 fw-bold text-white border-0 py-3" 
                                style="background: linear-gradient(135deg, #19B99A, #17A589); transition: transform 0.3s ease;"
                                onclick="downloadForm()" id="downloadBtn">
                            <i class="fas fa-download me-2"></i>Download the Form
                        </button>
                        <div id="downloadStatus" class="mt-2" style="font-size: 0.875rem;"></div>
                    </div>
                </div>
            </div>

            <!-- View Form Online Card -->
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow h-100" style="transition: transform 0.3s ease;">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 80px; height: 80px; background: linear-gradient(135deg, #19B99A, #17A589);">
                                <i class="fas fa-eye fa-2x text-white"></i>
                            </div>
                        </div>
                        <h3 class="h4 fw-bold mb-3" style="color: #333333;">View Form Online</h3>
                        <p class="mb-4" style="color: #333333;">
                            Access and view the form directly in your browser. Fill out your information online then download it.
                            and complete the remaining processes offline.
                        </p>
                        <div class="feature-list text-start mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-check-circle me-2" style="color: #19B99A;"></i>
                                <span style="color: #333333; font-size: 0.875rem;">Instant access to the form</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-check-circle me-2" style="color: #19B99A;"></i>
                                <span style="color: #333333; font-size: 0.875rem;">Real-time form validation</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle me-2" style="color: #19B99A;"></i>
                                <span style="color: #333333; font-size: 0.875rem;">Auto-save progress && download</span>
                            </div>
                        </div>
                        <a href="{{ route('universal') }}" class="btn btn-lg w-100 fw-bold text-white border-0 py-3 text-center d-block" 
                           style="background: linear-gradient(135deg, #19B99A, #17A589); transition: transform 0.3s ease;">
                            <i class="fas fa-eye me-2"></i>View the Form
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Centered Upload Button at Bottom -->
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <a href="{{ route('pdf.creates') }}" class="btn btn-lg fw-bold text-white border-0 py-3 px-5" 
                   style="background: linear-gradient(135deg, #19B99A, #17A589); transition: transform 0.3s ease; text-decoration: none;">
                    <i class="fas fa-upload me-2"></i>Click here to upload the form
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
}
.btn:hover {
    transform: translateY(-2px);
}
</style>

<script>
async function downloadForm() {
    const downloadBtn = document.getElementById('downloadBtn');
    const statusDiv = document.getElementById('downloadStatus');
    
    downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Checking Form...';
    downloadBtn.disabled = true;
    statusDiv.innerHTML = '';
    statusDiv.style.color = '#19B99A';
    
    try {
        const response = await fetch('{{ route("pdf.check.availability") }}');
        const data = await response.json();
        
        if (data.available) {
            statusDiv.innerHTML = `<i class="fas fa-check-circle me-1"></i> Form found: ${data.filename}`;
            statusDiv.style.color = '#19B99A';
            
            downloadBtn.innerHTML = '<i class="fas fa-download me-2"></i>Downloading...';
            
            const downloadLink = document.createElement('a');
            downloadLink.href = "{{ route('download.ucn.agreement') }}";
            downloadLink.target = '_blank';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            
            setTimeout(() => {
                downloadBtn.innerHTML = '<i class="fas fa-download me-2"></i>Download the Form';
                downloadBtn.disabled = false;
                statusDiv.innerHTML = '<i class="fas fa-info-circle me-1"></i> Download started. Check your downloads folder.';
                statusDiv.style.color = '#19B99A';
            }, 3000);
            
        } else {
            statusDiv.innerHTML = `<i class="fas fa-exclamation-triangle me-1"></i> ${data.message}`;
            statusDiv.style.color = '#333333';
            downloadBtn.innerHTML = '<i class="fas fa-download me-2"></i>Download the Form';
            downloadBtn.disabled = false;
        }
        
    } catch (error) {
        console.error('Error:', error);
        statusDiv.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Error checking form availability. Please try again.';
        statusDiv.style.color = '#333333';
        downloadBtn.innerHTML = '<i class="fas fa-download me-2"></i>Download the Form';
        downloadBtn.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    fetch('{{ route("pdf.check.availability") }}')
        .then(response => response.json())
        .then(data => {
            const statusDiv = document.getElementById('downloadStatus');
            if (data.available) {
                statusDiv.innerHTML = `<i class="fas fa-check-circle me-1"></i> Form ready: ${data.filename}`;
                statusDiv.style.color = '#19B99A';
            } else {
                statusDiv.innerHTML = `<i class="fas fa-info-circle me-1"></i> ${data.message}`;
                statusDiv.style.color = '#333333';
            }
        })
        .catch(error => {
            console.error('Error checking form availability:', error);
        });
});
</script>

@endsection