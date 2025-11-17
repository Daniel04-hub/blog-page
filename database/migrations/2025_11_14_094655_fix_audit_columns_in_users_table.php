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
        Schema::table('users', function (Blueprint $table) {
            // Drop the old string columns
            $table->dropColumn(['created_by', 'updated_by']);

            // Add them back as unsignedBigInteger (foreign keys to users table)
            $table->unsignedBigInteger('created_by')->nullable()->after('deleted_at');
            $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            $table->unsignedBigInteger('deleted_by')->nullable()->after('updated_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert back to strings
            $table->dropColumn(['created_by', 'updated_by', 'deleted_by']);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
        });
    }
};
