<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            line-height: 1.5;
            color: #333;
            margin: 0;
            padding: 15px;
            background-color: #f5f7fa;
        }
        
        .container {
            max-width: 750px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 6px;
            overflow: hidden;
        }
        
        .header {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #4361ee 0%, #7209b7 100%);
            color: white;
            border-bottom: 3px solid #4cc9f0;
        }
        
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }
        
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            opacity: 0.9;
        }
        
        .content {
            padding: 20px;
        }
        
        .section {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 6px;
            border-left: 4px solid #4361ee;
            page-break-inside: avoid;
        }
        
        .section h3 {
            color: #4361ee;
            margin: 0 0 12px;
            font-size: 16px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 8px;
        }
        
        .section h4 {
            color: #3a56d4;
            margin: 0 0 10px;
            font-size: 14px;
        }
        
        .agreement-text {
            background: #f0f4f8;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 12px;
            border-left: 3px solid #4cc9f0;
            font-size: 12px;
        }
        
        .data-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
            margin: 10px 0;
        }
        
        .data-field {
            background: #e8f5e8;
            padding: 8px;
            border-radius: 5px;
            border-left: 3px solid #28a745;
            font-size: 12px;
            font-weight: 500;
            text-align: center;
        }
        
        ol, ul {
            padding-left: 18px;
            font-size: 12px;
        }
        
        li {
            margin-bottom: 8px;
        }
        
        ol li::marker {
            font-weight: bold;
            color: #4361ee;
        }
        
        ul li::before {
            content: '•';
            color: #4361ee;
            font-weight: bold;
            display: inline-block;
            width: 1em;
            margin-left: -1em;
        }
        
        .form-section {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 12px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
            align-items: center;
        }
        
        .form-label {
            min-width: 130px;
            font-weight: bold;
            font-size: 12px;
            margin-right: 8px;
        }
        
        .blank-field {
            flex: 1;
            border-bottom: 1px solid #333;
            padding: 4px 8px;
            min-height: 20px;
            font-size: 12px;
        }
        
        .filled-field {
            flex: 1;
            border-bottom: 1px solid #333;
            padding: 4px 8px;
            min-height: 20px;
            font-size: 12px;
            background: #e8f5e8;
        }
        
        .director-section {
            background: white;
            border: 2px solid #4361ee;
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
            page-break-inside: avoid;
        }
        
        .attestation-section {
            background: white;
            border: 2px solid #4cc9f0;
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
            page-break-inside: avoid;
        }
        
        .stamp-area {
            margin-top: 15px;
            padding: 15px;
            border: 2px dashed #ccc;
            text-align: center;
            background-color: #f9f9f9;
            border-radius: 5px;
            page-break-inside: avoid;
            font-size: 12px;
        }
        
        .footer {
            text-align: center;
            padding: 15px;
            border-top: 2px solid #dee2e6;
            font-size: 10px;
            color: #6c757d;
            background: #f8f9fa;
            page-break-inside: avoid;
        }
        
        .signature-area {
            margin-top: 20px;
            padding: 15px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            page-break-inside: avoid;
        }
        
        .signature-line {
            width: 250px;
            border-bottom: 1px solid #333;
            margin: 20px auto 8px;
        }
        
        @page {
            size: A4;
            margin: 15mm;
        }
        
        @media print {
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Universal Control Number (UCN) Application Form</h1>
            <p>Filled Application | Generated on: {{ $download_date }}</p>
        </div>
        
        <div class="content">
            <!-- Page 1 -->
            <div class="section">
                <h3>Agreement</h3>
                <div class="agreement-text">
                    <p>
                        I accept <span class="data-field">{{ $organization_name ?? '________________________' }}</span> 
                        to use ShuleSoft for electronic payment integration on this day of 
                        <span class="data-field">{{ $day ?? '__' }}</span> / 
                        <span class="data-field">{{ $month ?? '__' }}</span> / 
                        <span class="data-field">{{ $year ?? '____' }}</span>.
                    </p>
                </div>
            </div>

            <div class="section">
                <h4>Terms of Services</h4>
                <ol>
                    <li>ShuleSoft Limited to provide ShuleSoft Services to the client which is integrated with Bank of Tanzania (BOT) TIPs service to accept Electronic Payments Via Eco Bank.</li>
                    <li>Client agrees that this is an addendum of the main contract of services, and this agreement will be void if the main contract is not functional.</li>
                    <li>The client agrees to provide including copy of your NIDA ID or driver's licenses from Signatory's to facilitate this integration.</li>
                    <li>The client agrees to accept variable payment amounts to their designated account.</li>
                </ol>
            </div>

            <div class="section">
                <h4>Security and Unauthorized Access</h4>
                <ol>
                    <li>The Customer agrees to implement and maintain appropriate security measures to protect against unauthorized access to the ShuleSoft system.</li>
                    <li>In the event of a suspected security breach, the Customer must notify ShuleSoft immediately.</li>
                    <li>ShuleSoft and the Customer agree to comply with all applicable Tanzanian data protection laws.</li>
                    <li>ShuleSoft will implement appropriate technical and organizational measures to protect personal data.</li>
                    <li>The Customer acknowledges that Tanzanian laws and regulations may change over time.</li>
                </ol>
            </div>

            <!-- Force page break after first page -->
            <div class="page-break"></div>

            <!-- Page 2 -->
            <div class="director-section">
                <h4>For Director or Equivalent Only</h4>
                <p class="agreement-text">
                    I hereby acknowledge and agree on behalf of my organisation to abide by all the terms of service for ShuleSoft Limited services of electronic payment during the course of these operations.
                </p>
                <div class="form-section">
                    <div class="form-row">
                        <span class="form-label">Full Name:</span>
                        <span class="filled-field">{{ $full_name ?? '________________________' }}</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label">Designation:</span>
                        <span class="filled-field">{{ $designation ?? '________________________' }}</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label">Telephone Number:</span>
                        <span class="filled-field">{{ $telephone ?? '________________________' }}</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label">Email:</span>
                        <span class="filled-field">{{ $email ?? '________________________' }}</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label">Signature:</span>
                        <span class="filled-field">{{ $signature ?? '________________________' }}</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label">Date:</span>
                        <span class="filled-field">{{ $date ?? '________________________' }}</span>
                    </div>
                    <div class="stamp-area">
                        <h4>Official Stamp</h4>
                        <p><em>(Please affix official stamp here in the printed document)</em></p>
                        <div style="height: 80px; border: 1px dashed #999; display: flex; align-items: center; justify-content: center; background: #f5f5f5;">
                            <span style="color: #999; font-size: 12px;">Official Stamp Area</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section">
                <h4>Attachments</h4>
                <p>To finalize this agreement, please provide:</p>
                <ul>
                    <li>ID Cards: Copies of NIDA cards or driver's licenses of authorized signatories.</li>
                </ul>
                <p><strong>Uploaded Documents:</strong> [Provided separately]</p>
            </div>

            <!-- Force page break after second page -->
            <div class="page-break"></div>

            <!-- Page 3 -->
            <div class="section">
                <h4>Application of Main Contract Terms</h4>
                <ol>
                    <li>This contract is subject to the terms and conditions of the main contract between the Parties.</li>
                    <li>In the event of any conflict or inconsistency, the main contract terms shall prevail.</li>
                    <li>The Customer acknowledges and agrees to the applicability of the main contract terms.</li>
                </ol>
            </div>

            <div class="section">
                <h4>School Fee Loan Acknowledgment</h4>
                <p class="agreement-text">
                    I acknowledge and agree on behalf of my organization that all school fees will be paid exclusively through the Universal Control Number (UCN) provided when a school fee loan is obtained.
                </p>
            </div>

            <div class="attestation-section">
                <h4>Attestation</h4>
                <div class="agreement-text">
                    <p>
                        I, <span class="data-field">{{ $attestation_name ?? '________________________' }}</span>, 
                        For and on behalf of <span class="data-field">{{ $attestation_organization ?? '________________________' }}</span> 
                        (Hereinafter Customer), hereby acknowledge that I have read, understood, and agree to be bound by these Terms and Conditions.
                    </p>
                </div>
                <div class="form-section">
                    <div class="form-row">
                        <span class="form-label">Signature:</span>
                        <span class="filled-field">{{ $attestation_signature ?? '________________________' }}</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label">Qualification:</span>
                        <span class="filled-field">{{ $attestation_qualification ?? '________________________' }}</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label">Date:</span>
                        <span class="filled-field">{{ $attestation_date ?? '________________________' }}</span>
                    </div>
                </div>
            </div>

            <div class="signature-area">
                <div class="signature-line"></div>
                <p><strong>Authorized Signature</strong></p>
                <p><em>(To be signed manually with attached documents)</em></p>
            </div>

            <div class="footer">
                <p><strong>Generated on:</strong> {{ $download_date }}</p>
                <p><strong>Submission Date:</strong> {{ $submission_date }}</p>
                <p>ShuleSoft Limited - Universal Control Number Application Form</p>
                <p><em>This is a computer-generated form. Original signed copy with attachments required for processing.</em></p>
            </div>
        </div>
    </div>
</body>
</html>