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
        Schema::create('submissions', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->foreignId('form_id');
            $table->foreignId('form_version_id'); // Gắn với snapshot schema
            $table->json('raw_data');          // original user input before transform
            $table->json('processed_data');    // transformed payload after pipeline
            $table->enum('status', ['queued', 'processed', 'failed'])->default('queued');
            $table->foreignId('created_by')->nullable()->index();
            $table->timestamps();

            $table->index('form_id', 'created_by');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
