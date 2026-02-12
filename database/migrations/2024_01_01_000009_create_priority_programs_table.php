<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('priority_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_program_id')->constrained()->cascadeOnDelete();
            $table->string('program_name');
            $table->text('target_description');
            $table->string('implementation_time');
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->index(['work_program_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('priority_programs');
    }
};
