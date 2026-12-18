<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incoming_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('transaction_id', 100)->unique();
            $table->decimal('withdrawal_amount', 12, 2);
            $table->decimal('service_fee', 12, 2);
            $table->decimal('estimated_amount_received', 12, 2);
            $table->string('transaction_type', 100);
            $table->string('status', 20);
            $table->string('file_path');
            $table->string('original_file_name');
            $table->dateTime('transaction_datetime');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_transactions');
    }
};
