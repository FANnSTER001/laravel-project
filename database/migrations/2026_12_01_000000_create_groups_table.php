<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Название группы');
            $table->integer('course')->nullable()->comment('Курс обучения');
            $table->string('specialty')->nullable()->comment('Специальность');
            $table->text('description')->nullable()->comment('Описание группы');
            $table->boolean('is_active')->default(true)->comment('Статус');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};