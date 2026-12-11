<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('level')->default('open')->index();
            $table->dateTime('starts_at');
            $table->unsignedInteger('entry_fee')->default(0);
            $table->unsignedSmallInteger('max_participants')->default(16);
            $table->string('status')->default('draft')->index();
            $table->json('bracket')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
