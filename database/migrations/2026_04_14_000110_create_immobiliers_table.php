<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('immobiliers', function (Blueprint $table) {
            $table->id();
            $table->string('asset_type');
            $table->string('transaction_type');
            $table->string('city');
            $table->decimal('budget', 12, 2)->nullable();
            $table->decimal('surface', 10, 2)->nullable();
            $table->text('criterias')->nullable();
            $table->text('desc')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('immobiliers');
    }
};
