<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('type')->default('class')->index();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->unsignedSmallInteger('max_participants')->default(8);
            $table->unsignedInteger('price')->default(0);
            $table->string('status')->default('scheduled')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_sessions');
    }
};
