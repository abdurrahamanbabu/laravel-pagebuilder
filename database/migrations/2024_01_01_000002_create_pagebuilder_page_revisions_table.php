<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagebuilder_page_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')
                ->constrained('pagebuilder_pages')
                ->cascadeOnDelete();
            $table->longText('content'); // JSON snapshot
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('page_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagebuilder_page_revisions');
    }
};
