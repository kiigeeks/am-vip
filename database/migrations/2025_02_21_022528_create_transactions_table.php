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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('status', ['maintenance', 'borrowed', 'in_use', 'sold', 'damaged']);
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('approve_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->date('returned_date')->nullable();
            $table->date('due_date')->nullable();
            $table->foreignId('office_id')->references('id')->on('offices')->onDelete('cascade');
            $table->enum('status_transaction', ['pending', 'success', 'returned', 'canceled'])->default('pending');
            $table->string('requested_by');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
