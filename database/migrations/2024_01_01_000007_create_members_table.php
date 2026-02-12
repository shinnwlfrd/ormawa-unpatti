<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nim', 50);
            $table->enum('role', ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara', 'ketua_bidang', 'koordinator', 'anggota']);
            $table->foreignId('division_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['active', 'inactive', 'keluar'])->default('active');
            $table->date('join_date');
            $table->date('exit_date')->nullable();
            $table->text('exit_reason')->nullable();
            $table->timestamps();

            $table->unique(['organization_id', 'period_id', 'user_id']);
            $table->index(['organization_id', 'period_id']);
            $table->index('role');
            $table->index('status');
            $table->index('nim');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
