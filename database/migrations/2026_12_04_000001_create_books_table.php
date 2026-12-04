<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->bigIncrements('book_id');
            $table->text('title');
            $table->text('author');
            $table->string('isbn', 13)->unique();
            $table->unsignedSmallInteger('publication_year');
            $table->unsignedInteger('available_copies')->default(0);
            // These catalog fields appear in the teacher's page reference; they extend the ER attributes.
            $table->string('category', 100)->default('General');
            $table->string('shelf', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
