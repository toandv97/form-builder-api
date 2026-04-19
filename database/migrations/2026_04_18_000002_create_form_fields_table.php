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
        Schema::create('form_fields', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->foreignId('form_id');
            $table->string('label');
            $table->string('placeholder')->nullable();
            $table->string('alias');
            $table->string('type'); // text, number, select, v.v.
            $table->boolean('required')->default(false);
            $table->text('default_value')->nullable();
            $table->json('validation_rules')->nullable(); // min, max, format...
            $table->json('additional_settings')->nullable(); // options cho select/checkbox
            $table->json('conditional_logic')->nullable(); // dependsOn, operator, value
            $table->integer('order')->default(0);
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();

            $table->index(['form_id', 'order']); // Tối ưu load fields theo form
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
