<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('period_id')->constrained()->cascadeOnDelete();
            $table->enum('program_type', ['general', 'division']);
            $table->string('title');
            $table->integer('year');
            $table->timestamps();

            $table->index(['organization_id', 'period_id']);
            $table->index('program_type');
        });

        Schema::create('work_program_divisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('division_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['work_program_id', 'division_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_program_divisions');
        Schema::dropIfExists('work_programs');
    }
};
