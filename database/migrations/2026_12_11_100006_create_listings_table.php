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
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('price')->nullable();
            $table->decimal('area_m2', 8, 2)->nullable();
            $table->unsignedTinyInteger('rooms')->nullable();
            $table->smallInteger('floor')->nullable();
            $table->unsignedTinyInteger('floors_total')->nullable();
            $table->unsignedSmallInteger('year_built')->nullable();
            $table->string('market')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('street')->nullable();
            $table->text('description')->nullable();
            $table->json('images')->nullable();
            $table->string('status')->default('active');
            $table->unsignedTinyInteger('score')->nullable();
            $table->string('user_status')->default('new');
            $table->text('user_note')->nullable();
            $table->timestamps();

            $table->index(['city', 'district', 'rooms', 'area_m2']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
