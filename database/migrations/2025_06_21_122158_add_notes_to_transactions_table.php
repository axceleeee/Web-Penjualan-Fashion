<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('transactions', function (Blueprint $table) {
        if (!Schema::hasColumn('transactions', 'notes')) {
            $table->text('notes')->nullable();
        }

        if (!Schema::hasColumn('transactions', 'address')) {
            $table->text('address')->nullable();
        }

        if (!Schema::hasColumn('transactions', 'zip_code')) {
            $table->string('zip_code')->nullable();
        }

        // Jangan tambahkan phone lagi jika sudah ada
    });
}

public function down()
{
    Schema::table('transactions', function (Blueprint $table) {
        $table->dropColumn(['phone', 'address', 'notes']);
    });
}
};
