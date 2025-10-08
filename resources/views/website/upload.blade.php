@extends('website.layout')<br><br>

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload PDF - ShuleSoft</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #19B99A;
            --primary-dark: #17a589;
            --light-bg: #f8f9fa;
            --dark-text: #333333;
            --light-text: #6c757d;
            --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: white;
            color: var(--dark-text);
            line-height: 1.6;
        }

        .upload-container {
            background-color: white;
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }

        .upload-card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
        }

        .upload-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .upload-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 1.5rem 2rem;
            border-bottom: none;
        }

        .upload-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 2rem;
            transition: var(--transition);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(25, 185, 154, 0.3);
        }

        .btn-outline-custom {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 2rem;
            transition: var(--transition);
        }

        .btn-outline-custom:hover {
            background-color: var(--primary-color);
            color: white;
        }

        .file-upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            transition: var(--transition);
            background-color: #f8fafc;
        }

        .file-upload-area:hover {
            border-color: var(--primary-color);
            background-color: #f0fdf9;
        }

        .file-upload-area.dragover {
            border-color: var(--primary-color);
            background-color: #e8faf5;
        }

        .file-info {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 1rem;
            margin-top: 1rem;
        }

        .alert-success-custom {
            background-color: #f0fdf9;
            border: 1px solid #19B99A;
            color: #0d9488;
            border-radius: 8px;
        }

        .alert-error-custom {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 8px;
        }

        .feature-list {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 1.5rem;
        }

        .feature-list li {
            margin-bottom: 0.5rem;
        }

        .feature-list i {
            color: var(--primary-color);
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="upload-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card upload-card">
                        <div class="upload-header text-center">
                            <h2 class="h3 mb-0"><i class="fas fa-cloud-upload-alt me-2"></i>Upload PDF Document</h2>
                        </div>
                        
                        <div class="card-body p-4 p-md-5">
                            @if(session('success'))
                                <div class="alert alert-success-custom d-flex align-items-center mb-4">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <div>{{ session('success') }}</div>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-error-custom d-flex align-items-center mb-4">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div>{{ session('error') }}</div>
                                </div>
                            @endif

                            <form action="{{ route('pdf.stores') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                                @csrf
                                
                                <div class="mb-4">
                                    <label for="pdf_file" class="form-label fw-semibold mb-3">
                                        Select PDF File
                                    </label>
                                    
                                    <div class="file-upload-area" id="fileUploadArea">
                                        <div class="upload-icon">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                        <h5 class="mb-2">Drag & Drop your PDF here</h5>
                                        <p class="text-muted mb-3">or click to browse files</p>
                                        <input 
                                            type="file" 
                                            name="pdf_file" 
                                            id="pdf_file"
                                            accept=".pdf"
                                            class="d-none"
                                            required
                                        >
                                        <button type="button" class="btn btn-outline-custom" onclick="document.getElementById('pdf_file').click()">
                                            <i class="fas fa-folder-open me-2"></i>Choose File
                                        </button>
                                        <div class="file-info d-none" id="fileInfo">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                                <span id="fileName" class="fw-medium"></span>
                                                <span id="fileSize" class="text-muted ms-2"></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @error('pdf_file')
                                        <div class="text-danger small mt-2">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    
                                    <div class="text-muted small mt-2">
                                        <i class="fas fa-info-circle me-1"></i>Maximum file size: 10MB • Supported format: PDF
                                    </div>
                                </div>

                                <div class="feature-list mb-4">
                                    <h6 class="fw-semibold mb-3">Before uploading, ensure your PDF:</h6>
                                    <ul class="list-unstyled mb-0">
                                        <li><i class="fas fa-check"></i> Is complete and properly filled</li>
                                        <li><i class="fas fa-check"></i> Contains all required signatures</li>
                                        <li><i class="fas fa-check"></i> Is clear and readable</li>
                                        <li><i class="fas fa-check"></i> Does not exceed 10MB in size</li>
                                    </ul>
                                </div>

                                <div class="d-flex gap-3 flex-wrap">
                                    <button 
                                        type="submit" 
                                        class="btn btn-primary-custom flex-fill"
                                        id="submitBtn"
                                    >
                                        <i class="fas fa-upload me-2"></i>Upload PDF
                                    </button>
                                 
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File input handling
        const fileInput = document.getElementById('pdf_file');
        const fileUploadArea = document.getElementById('fileUploadArea');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');
        const submitBtn = document.getElementById('submitBtn');
        const uploadForm = document.getElementById('uploadForm');

        fileInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                
                fileName.textContent = file.name;
                fileSize.textContent = `(${fileSizeMB} MB)`;
                fileInfo.classList.remove('d-none');
                
                // Validate file size
                if (file.size > 10 * 1024 * 1024) {
                    alert('File size exceeds 10MB limit. Please choose a smaller file.');
                    this.value = '';
                    fileInfo.classList.add('d-none');
                }
            }
        });

        // Drag and drop functionality
        fileUploadArea.addEventListener('click', function() {
            fileInput.click();
        });

        fileUploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        fileUploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });

        fileUploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
        });

        // Form submission handling
        uploadForm.addEventListener('submit', function(e) {
            if (!fileInput.files.length) {
                e.preventDefault();
                alert('Please select a PDF file to upload.');
                return;
            }
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Uploading...';
        });

        // Display selected file info on page load if returning with errors
        document.addEventListener('DOMContentLoaded', function() {
            if (fileInput.files.length) {
                const file = fileInput.files[0];
                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                
                fileName.textContent = file.name;
                fileSize.textContent = `(${fileSizeMB} MB)`;
                fileInfo.classList.remove('d-none');
            }
        });
    </script>
</body>
</html>
@endsection