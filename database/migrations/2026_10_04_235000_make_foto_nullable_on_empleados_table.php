<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('empleados', function (Blueprint $table) {
            $table->string('Foto')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('empleados')->whereNull('Foto')->update(['Foto' => '']);

        Schema::table('empleados', function (Blueprint $table) {
            $table->string('Foto')->nullable(false)->change();
        });
    }
};
