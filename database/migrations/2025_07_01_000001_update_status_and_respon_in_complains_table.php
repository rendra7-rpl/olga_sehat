<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateStatusAndResponInComplainsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('complains', function (Blueprint $table) {
            // Change status enum values
            $table->enum('status', ['Menunggu Respon', 'Sedang Diproses', 'Selesai', 'Ditolak'])->change();

            // Make respon column nullable
            $table->text('respon')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complains', function (Blueprint $table) {
            // Revert status enum values
            $table->enum('status', ['show', 'hide'])->change();

            // Make respon column not nullable
            $table->text('respon')->nullable(false)->change();
        });
    }
}
