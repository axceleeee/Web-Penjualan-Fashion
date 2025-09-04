<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Foreign key ke transactions.id
            $table->uuid('transactions_id'); // HARUS uuid!
            $table->foreign('transactions_id')
                  ->references('id')->on('transactions')
                  ->onDelete('cascade');

            $table->uuid('products_id');
            $table->foreign('products_id')->references('id')->on('products')->onDelete('cascade');
            $table->integer('qty');
            $table->integer('price');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};