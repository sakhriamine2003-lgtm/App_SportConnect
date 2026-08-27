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
        Schema::create('Sport', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('contenu');
            $table->date('date');

            $table->foreignId('user_id')
                ->unique();


             $table->foreignId('Competence_id')
                ->unique();



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Sportù');
    }
};
