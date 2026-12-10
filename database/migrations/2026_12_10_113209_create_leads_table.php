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
    Schema::create('leads', function (Blueprint $table) {
        $table->id();
        $table->string('type')->default('b2b'); // Тип: b2b (Опт) или stm (СТМ)
        $table->string('name'); // Контактное лицо
        $table->string('company')->nullable(); // Название компании
        $table->string('phone'); // Телефон
        $table->string('email')->nullable(); // Email
        $table->text('message')->nullable(); // Суть запроса / объём партии
        $table->string('status')->default('new'); // Статус: new, in_progress, done
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
