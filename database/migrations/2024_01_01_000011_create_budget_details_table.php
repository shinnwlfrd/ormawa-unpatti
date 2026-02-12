<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_program_id')->constrained()->cascadeOnDelete();
            $table->string('activity_description');
            $table->decimal('volume', 10, 2);
            $table->string('unit', 50);
            $table->decimal('total_cost', 15, 2);
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->index(['work_program_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_details');
    }
};
