<?php

use App\Models\Court;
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
        Schema::create('court_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Court::class)->constrained()->cascadeOnDelete();
            $table->string('day_type', 10);
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('court_rates');
    }
};
