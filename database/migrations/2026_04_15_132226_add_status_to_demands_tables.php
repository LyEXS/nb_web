<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['visas', 'immobiliers', 'informatiques', 'others'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('status')->default('En attente');
            });
        }
    }

    public function down(): void
    {
        $tables = ['visas', 'immobiliers', 'informatiques', 'others'];
        
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
