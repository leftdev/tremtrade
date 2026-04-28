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
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('timezone', 64)->default('America/Sao_Paulo')->after('phone');
            $table->boolean('notify_trades')->default(true)->after('timezone');
            $table->boolean('notify_alerts')->default(true)->after('notify_trades');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'timezone', 'notify_trades', 'notify_alerts']);
        });
    }
};
