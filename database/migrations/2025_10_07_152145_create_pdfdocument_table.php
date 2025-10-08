<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pdfdocument', function (Blueprint $table) {
             $table->id();
            $table->string('file_path')->nullable();
            $table->string('filename')->nullable();
            $table->string('mime_type')->default('application/pdf');
            $table->integer('size')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdfdocument');
    }
};
