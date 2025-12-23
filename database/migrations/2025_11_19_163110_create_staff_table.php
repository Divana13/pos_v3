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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->enum('gender', ['male', 'female']);
            $table->date('dob')->nullable();
            $table->string('phone');
            $table->integer('national_id');
            $table->string('id_image');
            $table->string('email')->nullable();
            $table->string('address');
            $table->string('emergency_contact')->nullable();
            $table->string('emergency_tel')->nullable();
            $table->float('salary', 8 ,2)->default(0);
            $table->boolean('is_sale')->default(0);
            $table->date('start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
