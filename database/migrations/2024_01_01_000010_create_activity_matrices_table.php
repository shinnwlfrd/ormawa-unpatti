<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_matrices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_program_id')->constrained()->cascadeOnDelete();
            $table->string('program_name');
            $table->string('activity_name');
            $table->text('achievement_indicator');
            $table->string('achievement_target');
            $table->string('implementation_time');
            $table->decimal('budget', 15, 2)->default(0);
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->index(['work_program_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_matrices');
    }
};
