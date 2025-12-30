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
        Schema::create('form_fields', function (Blueprint $table) {
             $table->id();
        $table->foreignId('form_id')->constrained()->onDelete('cascade');
        $table->string('label');
        $table->string('type'); // text, textarea, number, date, dropdown, checkbox, radio
        $table->boolean('required')->default(false);
        $table->string('placeholder')->nullable();
        $table->integer('sort_order')->default(0);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
