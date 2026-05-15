<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('persona_id')->nullable()->after('id')->constrained('personas')->nullOnDelete();
            $table->foreignId('estado_id')->nullable()->after('email')->constrained('estados')->nullOnDelete();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['persona_id']);
            $table->dropForeign(['estado_id']);
            $table->dropColumn(['persona_id', 'estado_id', 'deleted_at']);
        });
    }
};
