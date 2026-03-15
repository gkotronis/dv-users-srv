<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('dv_users_roles') && !Schema::hasTable('dv_roles')) {
            Schema::rename('dv_users_roles', 'dv_roles');
        }

        if (!Schema::hasTable('dv_user_role')) {
            Schema::create('dv_user_role', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('dv_user_id');
                $table->unsignedBigInteger('dv_role_id');
                $table->timestamp('date_created')->useCurrent();
                $table->timestamp('last_changed')->nullable();

                $table->foreign('dv_user_id')->references('id')->on('dv_users')->cascadeOnDelete();
                $table->foreign('dv_role_id')->references('id')->on('dv_roles')->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('dv_users_roles_has_dv_users')) {
            $rows = DB::table('dv_users_roles_has_dv_users')
                ->select('dv_users_id as dv_user_id', 'dv_users_roles_id as dv_role_id')
                ->get();

            foreach ($rows as $row) {
                DB::table('dv_user_role')->updateOrInsert(
                    [
                        'dv_user_id' => $row->dv_user_id,
                        'dv_role_id' => $row->dv_role_id,
                    ],
                    [
                        'last_changed' => now(),
                    ]
                );
            }

            Schema::drop('dv_users_roles_has_dv_users');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('dv_users_roles_has_dv_users')) {
            Schema::create('dv_users_roles_has_dv_users', function (Blueprint $table) {
                $table->integer('dv_users_roles_id');
                $table->integer('dv_users_id');
                $table->primary(['dv_users_roles_id', 'dv_users_id']);
            });
        }

        if (Schema::hasTable('dv_user_role')) {
            $rows = DB::table('dv_user_role')
                ->select('dv_user_id', 'dv_role_id')
                ->get();

            foreach ($rows as $row) {
                DB::table('dv_users_roles_has_dv_users')->updateOrInsert([
                    'dv_users_roles_id' => $row->dv_role_id,
                    'dv_users_id' => $row->dv_user_id,
                ]);
            }

            Schema::drop('dv_user_role');
        }

        if (Schema::hasTable('dv_roles') && !Schema::hasTable('dv_users_roles')) {
            Schema::rename('dv_roles', 'dv_users_roles');
        }
    }
};
