<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // $table->unsignedBigInteger('class_id');
            // $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            $table->string('class');
            $table->string('subject');
            $table->string('marks');
            // $table->decimal('avg', 5, 2)->default(0);
            // $table->char('grade', 2)->nullable();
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
