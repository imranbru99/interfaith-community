<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_nights', function (Blueprint $table) {
            $table->id();
            $table->string('gathering_name');
            $table->string('host_name');
            $table->date('meets_on')->nullable();
            $table->string('traditions');
            $table->unsignedInteger('seats')->default(0);
            $table->boolean('debate_off')->default(false);
            $table->text('question')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_nights');
    }
};
