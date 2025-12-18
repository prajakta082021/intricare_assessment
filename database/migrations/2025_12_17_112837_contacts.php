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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index()->nullable();
            $table->string('email')->index()->nullable();
            $table->string('phone')->nullable();
            $table->string('gender',10)->index()->nullable();
            $table->string('profile_img')->nullable();
            $table->string('additional_doc')->nullable(); 
            $table->string('secondary_email')->nullable(); 
            $table->string('secondary_phone')->nullable(); 
            $table->integer('merge_status',5)->default(0); 
            $table->integer('merge_to')->default(0); 
            $table->text('additional_field_value')->nullable();
            $table->integer('added_by')->index(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    { 
        Schema::dropIfExists('contacts');
    }
};
