<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addRole = !Schema::hasColumn('users', 'role');
        $addIsActive = !Schema::hasColumn('users', 'is_active');

        if ($addRole || $addIsActive) {
            Schema::table('users', function (Blueprint $table) use ($addRole, $addIsActive) {
                if ($addRole) {
                    $table->string('role')->default('pelanggan');
                }

                if ($addIsActive) {
                    $table->boolean('is_active')->default(true);
                }
            });
        }
    }

    public function down(): void
    {
        $dropRole = Schema::hasColumn('users', 'role');
        $dropIsActive = Schema::hasColumn('users', 'is_active');

        if ($dropRole || $dropIsActive) {
            Schema::table('users', function (Blueprint $table) use ($dropRole, $dropIsActive) {
                $columns = [];

                if ($dropRole) {
                    $columns[] = 'role';
                }

                if ($dropIsActive) {
                    $columns[] = 'is_active';
                }

                $table->dropColumn($columns);
            });
        }
    }
};
