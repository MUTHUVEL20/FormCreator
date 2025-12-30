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
       
            
              Schema::table('form_fields', function (Blueprint $table) {
            $table->dropForeign(['form_id']);
        });
        
        Schema::table('field_options', function (Blueprint $table) {
            $table->dropForeign(['field_id']);
        });


         // Add foreign keys with cascade delete
        Schema::table('form_fields', function (Blueprint $table) {
            $table->foreign('form_id')
                  ->references('id')
                  ->on('forms')
                  ->onDelete('cascade');
        });
        
        Schema::table('field_options', function (Blueprint $table) {
            $table->foreign('field_id')
                  ->references('id')
                  ->on('form_fields')
                  ->onDelete('cascade');
        });
        
        
      
      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop cascade constraints
        Schema::table('form_fields', function (Blueprint $table) {
            $table->dropForeign(['form_id']);
        });
        
        Schema::table('field_options', function (Blueprint $table) {
            $table->dropForeign(['field_id']);
        });
    }
};
