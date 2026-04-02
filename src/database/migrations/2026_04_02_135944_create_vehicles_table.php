<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate', 8)->unique();
            $table->string('brand', 50);
            $table->string('model', 100);
            $table->smallInteger('year');
            $table->string('color', 30)->nullable();
            $table->enum('fuel_type', ['gasoline', 'ethanol', 'diesel', 'flex', 'electric']);
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->unsignedInteger('mileage')->default(0);
            $table->string('chassis', 17)->unique()->nullable();
            $table->string('renavam', 11)->unique()->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};