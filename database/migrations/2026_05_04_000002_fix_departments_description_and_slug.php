<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * - `description` becomes nullable: the create form treats it as
     *   optional, and a missing description previously failed the insert.
     * - `slug` becomes unique so two departments cannot share a slug.
     *
     * Note: if an existing database already contains duplicate slugs, the
     * unique index will fail until those rows are de-duplicated.
     */
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Note: restoring the NOT NULL constraint on `description` will fail
     * if any department has a null description at rollback time.
     */
    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->text('description')->nullable(false)->change();
        });
    }
};
