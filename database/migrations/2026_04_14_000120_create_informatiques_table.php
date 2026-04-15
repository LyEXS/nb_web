<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informatiques', function (Blueprint $table) {
            $table->id();
            $table->string('prestation_type');
            $table->string('project_name');
            $table->decimal('budget', 12, 2)->nullable();
            $table->text('functionnalities')->nullable();
            $table->text('desc')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informatiques');
    }
};
