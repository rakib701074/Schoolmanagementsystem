<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('teacher_code')->unique();

            $table->string('gender')->nullable();

            $table->date('dob')->nullable();

            $table->date('joining_date')->nullable();

            $table->string('qualification')->nullable();

            $table->integer('experience')->nullable();

            $table->decimal('salary', 10, 2)->nullable();

            $table->string('photo')->nullable();

            $table->text('address')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
