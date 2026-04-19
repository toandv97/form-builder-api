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
        Schema::create('audit_logs', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('action'); // create, update, delete, submit,...
            $table->string('entity_type'); // Form, Field, Submission
            $table->unsignedBigInteger('entity_id');
            $table->json('before_snapshot')->nullable(); // Dữ liệu trước khi sửa
            $table->json('after_snapshot')->nullable();  // Dữ liệu sau khi sửa
            $table->foreignId('created_by')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('action');
            $table->index('created_at');
            $table->index(['entity_type', 'entity_id']); // Truy vấn lịch sử theo thực thể
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
