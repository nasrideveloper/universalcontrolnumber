<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Model\Document;
use App\Model\PdfDocument;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class PdfController extends Controller
{
    /**
     * Download the UCN Agreement PDF from storage
     */
    public function downloadUcnAgreement()
    {
        try {
            // Get the latest PDF document from the database
            $pdfRecord = Document::latest()->first();
            
            if (!$pdfRecord) {
                return redirect()->back()->with('error', 'PDF form not found in database.');
            }

            // Check if file_path is not null and file exists
            if (!$pdfRecord->file_path) {
                return redirect()->back()->with('error', 'File path is missing in database record.');
            }

            // Check if file exists in storage
            if (!Storage::disk('local')->exists($pdfRecord->file_path)) {
                return redirect()->back()->with('error', 'PDF file not found in storage. File path: ' . $pdfRecord->file_path);
            }

            // Get the file path and download
            $filePath = Storage::disk('local')->path($pdfRecord->file_path);
            
            return Response::download($filePath, $pdfRecord->filename, [
                'Content-Type' => $pdfRecord->mime_type ?? 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $pdfRecord->filename . '"',
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error downloading PDF: ' . $e->getMessage());
        }
    }

    /**
     * Get the original form download (for the download button)
     */
    public function downloadOriginalForm()
    {
        try {
            // Get the latest document or search for specific filename pattern
            $pdfRecord = Document::where('filename', 'like', '%UCN AGREEMENT FORM%')
                            ->orWhere('filename', 'like', '%agreement%')
                            ->latest()
                            ->first();

            // If no specific agreement form found, get the latest PDF
            if (!$pdfRecord) {
                $pdfRecord = Document::latest()->first();
            }

            if (!$pdfRecord) {
                return response()->json([
                    'success' => false,
                    'message' => 'No form available for download. Please contact support.'
                ], 404);
            }

            // Check if file_path exists and is not null
            if (!$pdfRecord->file_path) {
                return response()->json([
                    'success' => false,
                    'message' => 'File path is missing in database record.'
                ], 404);
            }

            if (!Storage::disk('local')->exists($pdfRecord->file_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Form file not found in storage. Path: ' . $pdfRecord->file_path
                ], 404);
            }

            $filePath = Storage::disk('local')->path($pdfRecord->file_path);
            
            return Response::download($filePath, $pdfRecord->filename, [
                'Content-Type' => $pdfRecord->mime_type ?? 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $pdfRecord->filename . '"',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error downloading form: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if form is available for download
     */
    public function checkFormAvailability()
    {
        $pdfRecord = Document::latest()->first();
        
        $available = false;
        $message = 'No form available';
        
        if ($pdfRecord) {
            if ($pdfRecord->file_path && Storage::disk('local')->exists($pdfRecord->file_path)) {
                $available = true;
                $message = 'Form is available for download';
            } else {
                $message = 'Form record exists but file is missing or path is invalid';
            }
        }
        
        return response()->json([
            'available' => $available,
            'filename' => $pdfRecord ? $pdfRecord->filename : null,
            'file_path' => $pdfRecord ? $pdfRecord->file_path : null,
            'message' => $message
        ]);
    }

    /**
     * Display the upload form
     */
    public function create()
    {
        return view('pdf.upload');
    }

    public function creates()
    {
        return view('website.upload');
    }

    /**
     * Store uploaded PDF - FIXED VERSION
     */
    public function store(Request $request)
    {
        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:10240', // 10MB max
        ]);

        try {
            // Store the file in storage/app/pdfdocuments
            $file = $request->file('pdf_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('pdfdocuments', $filename, 'local');

            // Verify the file was stored
            if (!$filePath) {
                throw new \Exception('Failed to store file.');
            }

            // Create record in database with file path
            $pdfRecord = Document::create([
                'file_path' => $filePath,
                'filename' => $filename,
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);

            return redirect()->back()->with('success', 'PDF uploaded successfully! File path: ' . $filePath);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error uploading PDF: ' . $e->getMessage());
        }
    }


     public function stores(Request $request)
    {
        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:10240', // 10MB max
        ]);

        try {
            // Store the file in storage/app/pdfdocuments
            $file = $request->file('pdf_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('pdfdocumenty', $filename, 'local');

            // Verify the file was stored
            if (!$filePath) {
                throw new \Exception('Failed to store file.');
            }

            // Create record in database with file path
            $pdfRecord = PdfDocument::create([
                'file_path' => $filePath,
                'filename' => $filename,
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);

            return redirect()->back()->with('success', 'PDF uploaded successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error uploading PDF: ' . $e->getMessage());
        }
    }


    /**
     * View PDF in browser
     */
    public function viewUcnAgreement()
    {
        try {
            $pdfRecord = Document::latest()->first();
            
            if (!$pdfRecord) {
                return redirect()->back()->with('error', 'PDF form not found in database.');
            }

            if (!$pdfRecord->file_path) {
                return redirect()->back()->with('error', 'File path is missing in database record.');
            }

            if (!Storage::disk('local')->exists($pdfRecord->file_path)) {
                return redirect()->back()->with('error', 'PDF file not found in storage.');
            }

            $filePath = Storage::disk('local')->path($pdfRecord->file_path);
            
            return Response::file($filePath, [
                'Content-Type' => $pdfRecord->mime_type ?? 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $pdfRecord->filename . '"',
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error viewing PDF: ' . $e->getMessage());
        }
    }

    /**
     * List all uploaded PDFs with file existence check
     */
    public function index()
    {
        $pdfs = Document::latest()->get()->map(function($pdf) {
            $pdf->file_exists = $pdf->file_path && Storage::disk('local')->exists($pdf->file_path);
            return $pdf;
        });
        
        return view('pdf.index', compact('pdfs'));
    }

    /**
     * Delete PDF
     */
    public function destroy($id)
    {
        try {
            $pdfRecord = Document::findOrFail($id);
            
            // Delete file from storage if path exists
            if ($pdfRecord->file_path && Storage::disk('local')->exists($pdfRecord->file_path)) {
                Storage::disk('local')->delete($pdfRecord->file_path);
            }
            
            // Delete record from database
            $pdfRecord->delete();
            
            return redirect()->route('pdf.index')->with('success', 'PDF deleted successfully!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error deleting PDF: ' . $e->getMessage());
        }
    }

    /**
     * Debug function to check storage and database status
     */
    public function debugStorage()
    {
        $documents = Document::all();
        $storageFiles = Storage::disk('local')->files('pdfdocuments');
        
        return response()->json([
            'database_records' => $documents,
            'storage_files' => $storageFiles,
            'storage_path' => storage_path('app/pdfdocuments')
        ]);
    }

    /**
     * Fix missing files - Admin function
     */
    public function fixMissingFiles()
    {
        try {
            $documents = Document::all();
            $fixed = 0;
            $errors = [];
            
            foreach ($documents as $document) {
                if (!$document->file_path || !Storage::disk('local')->exists($document->file_path)) {
                    // Try to find the file in storage
                    $files = Storage::disk('local')->files('pdfdocuments');
                    $foundFile = null;
                    
                    foreach ($files as $file) {
                        if (strpos($file, $document->filename) !== false) {
                            $foundFile = $file;
                            break;
                        }
                    }
                    
                    if ($foundFile) {
                        $document->file_path = $foundFile;
                        $document->save();
                        $fixed++;
                    } else {
                        $errors[] = "Could not find file for: " . $document->filename;
                    }
                }
            }
            
            return response()->json([
                'fixed' => $fixed,
                'errors' => $errors,
                'message' => 'Fixed ' . $fixed . ' records'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Keep your existing methods for generating filled PDFs
    public function downloadUcnAgreementWithData(Request $request)
    {
        $data = $request->except(['stamp', 'id_documents', '_token']);
        
        $data['title'] = 'Universal Control Number (UCN) Application Form - Filled';
        $data['download_date'] = date('Y-m-d H:i:s');
        $data['submission_date'] = date('Y-m-d');

        $pdf = Pdf::loadView('pdf.ucn-agreement-filled', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('UCN-Application-Filled-' . date('Y-m-d') . '.pdf');
    }

    public function generateFilledPdf(Request $request)
    {
        $data = $request->except(['_token']);
        
        $data['title'] = 'Universal Control Number (UCN) Application Form - Filled';
        $data['download_date'] = date('Y-m-d H:i:s');
        $data['submission_date'] = date('Y-m-d');

        $pdf = Pdf::loadView('pdf.ucn-agreement-filled', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('UCN-Application-Filled-' . date('Y-m-d') . '.pdf');
    }
}