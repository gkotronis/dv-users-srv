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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dv_user_role');
    }
};
