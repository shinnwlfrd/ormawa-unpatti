<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique()->index();
            $table->string('logo')->nullable();
            $table->enum('category', ['BEM', 'HIMA', 'UKM', 'ORMAWA', 'KOMUNITAS', 'LAINNYA']);
            $table->string('faculty')->nullable();
            $table->text('description')->nullable();
            $table->json('email')->nullable();
            $table->json('phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('category');
            $table->index('faculty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
