<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('outgoing_transactions', function (Blueprint $table) {
            $table->text('note')->nullable();
        });

        Schema::table('incoming_transactions', function (Blueprint $table) {
            $table->text('note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('incoming_transactions', function (Blueprint $table) {
            $table->dropColumn('note');
        });

        Schema::table('outgoing_transactions', function (Blueprint $table) {
            $table->dropColumn('note');
        });
    }
};
