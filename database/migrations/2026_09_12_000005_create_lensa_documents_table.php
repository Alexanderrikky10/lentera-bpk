<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lensa_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lensa_folder_id')->constrained('lensa_folders')->cascadeOnDelete();
            $table->foreignId('lensa_category_id')->constrained('lensa_categories')->restrictOnDelete();
            $table->string('name', 200);
            $table->date('activity_date');
            $table->text('description')->nullable();
            $table->enum('media_type', ['image', 'video']);
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index('activity_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lensa_documents');
    }
};
