<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiet_sits', function (Blueprint $table) {
            $table->id();
            $table->string('sit_name');
            $table->date('sat_on')->nullable();
            $table->string('verse_line');
            $table->unsignedInteger('minutes')->default(0);
            $table->boolean('alone')->default(false);
            $table->string('method');
            $table->text('afterword')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiet_sits');
    }
};
