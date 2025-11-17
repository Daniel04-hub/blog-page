<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Add created_by after id (PostgreSQL ignores order hints but kept for compatibility)
            if (! Schema::hasColumn('posts', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('id');
            }
            // Add updated_by after created_by
            if (! Schema::hasColumn('posts', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }
            // Add deleted_by after updated_by (if updated_by exists)
            if (! Schema::hasColumn('posts', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable()->after('updated_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'created_by')) {
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('posts', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('posts', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
        });
    }
};
