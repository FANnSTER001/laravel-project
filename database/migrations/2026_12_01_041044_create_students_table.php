<?php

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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('firstName')->comment('Имя студента');
            $table->string('lastName')->comment('Фамилия студента');
            $table->string('middleName')->comment('Отчество студента');
            $table->string('email')->unique()->comment('Почта студента');
            $table->date('birthDate')->nullable()->comment('Дата рождения');
            $table->boolean('isActive')->default(true)->comment('Статус');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
