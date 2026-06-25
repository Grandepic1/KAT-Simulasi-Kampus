<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('option_a');
            $table->string('option_b');
            $table->json('effect_a');
            $table->json('effect_b');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_events');
    }
};
