<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('annances', function (Blueprint $table) {
            $table->id();
            $table->string('title',20);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->integer('age')->unsigned();
            $table->date('datenaissance');
            $table->boolean('confirmed');
            $table->string('email')->unique();
            $table->enum('filiére',['homme','femme'])->default('homme');
            //$table->foreignId('user_id')->constrained()->onDelete('cascade');
             // Créateur de l'annonce
             $table->integer('group_id');
             $table->foreign('group_id')->references('id')->on('groupes')->onDelete('oncascade');
            $table->timestamps();
            //php artisan make:migrate
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annances');
    }
};
