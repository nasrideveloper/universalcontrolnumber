<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filename = 'SHULESOFT UCN AGREEMENT FORM-og (4).pdf';
        $pdfPath = storage_path('app/seed-pdfs/' . $filename);
        
        if (file_exists($pdfPath)) {
            // Copy file to public storage
            $storagePath = 'pdfs/' . $filename;
            Storage::put($storagePath, file_get_contents($pdfPath));
            
            Pdf::create([
                'file_path' => $storagePath,
                'filename' => $filename,
                'mime_type' => 'application/pdf',
                'size' => filesize($pdfPath)
            ]);
            
            $this->command->info('PDF seeded successfully!');
        } else {
            $this->command->error('PDF file not found at: ' . $pdfPath);
            $this->command->info('Please place your PDF file in: storage/app/seed-pdfs/');
        }
    }
}