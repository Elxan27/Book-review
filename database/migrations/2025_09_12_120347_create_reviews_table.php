<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id(); // PK + AUTO_INCREMENT
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete(); // idx + FK

            // cascadeonDelete() means that if any book is deleted from the database, 
            //all reviews related with that spesific book should be deleted as well

            $table->text('review');
            $table->unsignedTinyInteger('rating');
            $table->timestamps();
    });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};