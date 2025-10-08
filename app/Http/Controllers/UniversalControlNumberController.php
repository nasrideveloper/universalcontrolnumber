<?php

namespace App\Http\Controllers;

use App\Model\UniversalControlNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UniversalControlNumberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applications = UniversalControlNumber::orderBy('created_at', 'desc')->get();
        return view('universal-control-numbers.index', compact('applications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('universal-control-numbers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'organization_name' => 'required|string|max:255',
            'day' => 'required|string|max:2',
            'month' => 'required|string|max:2',
            'year' => 'required|string|max:4',
            'full_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'signature' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'id_documents' => 'required|array|min:1',
            'id_documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
            'attestation_name' => 'required|string|max:255',
            'attestation_organization' => 'required|string|max:255',
            'attestation_signature' => 'required|string|max:255',
            'attestation_qualification' => 'required|string|max:255',
            'attestation_date' => 'required|date',
            'director_enabled' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Handle multiple ID documents
            $idDocumentsPaths = [];
            if ($request->hasFile('id_documents')) {
                foreach ($request->file('id_documents') as $document) {
                    $idDocumentsPaths[] = $this->uploadFile($document, 'id_documents');
                }
            }

            // Create the application
            $application = UniversalControlNumber::create([
                'organization_name' => $request->organization_name,
                'day' => $request->day,
                'month' => $request->month,
                'year' => $request->year,
                'full_name' => $request->director_enabled ? $request->full_name : null,
                'designation' => $request->director_enabled ? $request->designation : null,
                'telephone' => $request->director_enabled ? $request->telephone : null,
                'email' => $request->director_enabled ? $request->email : null,
                'signature' => $request->director_enabled ? $request->signature : null,
                'date' => $request->director_enabled ? $request->date : null,
                'stamp' => null,
                'id_documents' => $idDocumentsPaths,
                'attestation_name' => $request->attestation_name,
                'attestation_organization' => $request->attestation_organization,
                'attestation_signature' => $request->attestation_signature,
                'attestation_qualification' => $request->attestation_qualification,
                'attestation_date' => $request->attestation_date,
                'status' => 'pending',
                'director_enabled' => $request->director_enabled ?? false
            ]);

            // Store form data in session for PDF generation
            $formDataForPdf = $request->except(['id_documents', '_token']);
            session(['form_data_for_pdf' => $formDataForPdf]);

            return redirect()->back()
                ->with('success', 'UCN application submitted successfully! Your filled PDF form is being downloaded.')
                ->with('download_pdf', true);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error submitting application: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(UniversalControlNumber $universalControlNumber)
    {
        return view('universal-control-numbers.show', compact('universalControlNumber'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UniversalControlNumber $universalControlNumber)
    {
        return view('universal-control-numbers.edit', compact('universalControlNumber'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UniversalControlNumber $universalControlNumber)
    {
        $validator = Validator::make($request->all(), [
            'organization_name' => 'required|string|max:255',
            'day' => 'required|string|max:2',
            'month' => 'required|string|max:2',
            'year' => 'required|string|max:4',
            'full_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'signature' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'id_documents' => 'nullable|array',
            'id_documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
            'attestation_name' => 'required|string|max:255',
            'attestation_organization' => 'required|string|max:255',
            'attestation_signature' => 'required|string|max:255',
            'attestation_qualification' => 'required|string|max:255',
            'attestation_date' => 'required|date',
            'status' => 'required|in:pending,approved,rejected',
            'director_enabled' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = $request->except(['id_documents']);
            
            // Handle ID documents update
            if ($request->hasFile('id_documents')) {
                // Delete old files
                if ($universalControlNumber->id_documents) {
                    foreach ($universalControlNumber->id_documents as $oldDocument) {
                        Storage::delete($oldDocument);
                    }
                }
                
                $idDocumentsPaths = [];
                foreach ($request->file('id_documents') as $document) {
                    $idDocumentsPaths[] = $this->uploadFile($document, 'id_documents');
                }
                $data['id_documents'] = $idDocumentsPaths;
            }

            // Clear director fields if not enabled
            if (!$request->director_enabled) {
                $data['full_name'] = null;
                $data['designation'] = null;
                $data['telephone'] = null;
                $data['email'] = null;
                $data['signature'] = null;
                $data['date'] = null;
            }
            
            $data['stamp'] = null;
            $data['director_enabled'] = $request->director_enabled ?? false;

            $universalControlNumber->update($data);

            return redirect()->route('universal-control-numbers.index')
                ->with('success', 'UCN application updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating application: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UniversalControlNumber $universalControlNumber)
    {
        try {
            // Delete associated files
            if ($universalControlNumber->id_documents) {
                foreach ($universalControlNumber->id_documents as $document) {
                    Storage::delete($document);
                }
            }

            $universalControlNumber->delete();

            return redirect()->route('universal-control-numbers.index')
                ->with('success', 'UCN application deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting application: ' . $e->getMessage());
        }
    }

    /**
     * Approve application
     */
    public function approve(UniversalControlNumber $universalControlNumber)
    {
        $universalControlNumber->update(['status' => 'approved']);
        
        return redirect()->back()
            ->with('success', 'Application approved successfully!');
    }

    /**
     * Reject application
     */
    public function reject(UniversalControlNumber $universalControlNumber)
    {
        $universalControlNumber->update(['status' => 'rejected']);
        
        return redirect()->back()
            ->with('success', 'Application rejected successfully!');
    }

    /**
     * Show success page after submission
     */
    public function success()
    {
        return view('universal-control-numbers.success');
    }

    /**
     * Helper function to handle file uploads
     */
    private function uploadFile($file, $folder)
    {
        if (!$file) {
            return null;
        }

        $fileName = time() . '_' . $file->getClientOriginalName();
        return $file->storeAs($folder, $fileName, 'public');
    }
}