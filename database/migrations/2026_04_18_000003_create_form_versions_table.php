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
        Schema::create('form_versions', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->foreignId('form_id');
            $table->integer('version');
            $table->json('schema_snapshot'); // Lưu toàn bộ fields tại thời điểm version này được tạo
            $table->foreignId('created_by')->nullable()->index();
            $table->timestamps();

            $table->unique(['form_id', 'version']); // Truy xuất nhanh version cụ thể
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_versions');
    }
};
