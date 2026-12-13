<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagebuilder_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['page', 'container', 'section'])->default('page');
            $table->longText('content'); // JSON
            $table->string('thumbnail')->nullable();
            $table->boolean('is_global')->default(false);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('is_global');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagebuilder_templates');
    }
};
