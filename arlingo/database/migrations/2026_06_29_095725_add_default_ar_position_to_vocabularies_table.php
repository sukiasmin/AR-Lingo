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
        Schema::table('vocabularies', function (Blueprint $table) {
            $table->float('default_scale')->default(0.14)->after('target_index');
            $table->float('default_pos_x')->default(0.0)->after('default_scale');
            $table->float('default_pos_y')->default(0.0)->after('default_pos_x');
        });
    }

    public function down(): void
    {
        Schema::table('vocabularies', function (Blueprint $table) {
            $table->dropColumn(['default_scale', 'default_pos_x', 'default_pos_y']);
        });
    }
};
