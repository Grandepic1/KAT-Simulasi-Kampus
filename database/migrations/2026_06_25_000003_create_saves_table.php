<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('player_name');
            $table->string('major')->default('Teknik Informatika');
            $table->unsignedTinyInteger('week')->default(1);
            $table->decimal('gpa', 3, 2)->default(3.00);
            $table->integer('energy')->default(100);
            $table->integer('stress')->default(20);
            $table->integer('money')->default(1000000);
            $table->integer('relation')->default(50);
            $table->unsignedTinyInteger('action_points')->default(10);
            $table->json('assignments')->nullable();
            $table->json('achievements')->nullable();
            $table->json('history')->nullable();
            $table->boolean('is_finished')->default(false);
            $table->string('ending_key')->nullable();
            $table->text('ending_text')->nullable();
            $table->integer('final_score')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saves');
    }
};
