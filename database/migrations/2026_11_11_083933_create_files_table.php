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
        Schema::create('files', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('disk')->comment('Имя диска Laravel или external для внешней ссылки');
            $table->string('path')->comment('Ключ объекта на диске или полный URL для external');
            $table->string('original_name')->nullable();
            $table->string('mime')->nullable();
            $table->float('size')->nullable();
            $table->string('hash')->nullable();

            $table->string('model_type')->nullable();
            $table->uuid('model_id')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['model_type', 'model_id']);
            $table->unique(['model_type', 'model_id', 'disk', 'path'], 'files_model_disk_path_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
