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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('total_pages');
            $table->unsignedInteger('pages_read')->default(0);
            $table->boolean('is_active')->default(false);
            $table->string('author');
            $table->date('started_when')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE books ADD CONSTRAINT chk_pages_read CHECK (pages_read <= total_pages)');
        DB::statement('ALTER TABLE books ADD CONSTRAINT check_total_pages CHECK (total_pages > 0)');
        DB::statement('ALTER TABLE books ADD CONSTRAINT check_pages_read CHECK (pages_read >= 0)');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
