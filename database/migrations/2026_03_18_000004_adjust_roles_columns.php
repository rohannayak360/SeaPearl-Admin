<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            if (Schema::hasColumn('roles', 'name')) {
                $table->string('name', 100)->change();
            }
            if (Schema::hasColumn('roles', 'description')) {
                $table->text('description')->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            if (Schema::hasColumn('roles', 'name')) {
                $table->string('name')->change();
            }
            if (Schema::hasColumn('roles', 'description')) {
                $table->string('description')->change();
            }
        });
    }
};
