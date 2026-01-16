<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('salary', 12, 2)->default(0)->after('nip');
            $table->string('employee_id')->nullable()->unique()->after('id');
            $table->string('position')->nullable()->after('salary');
            $table->string('department')->nullable()->after('position');
            $table->date('join_date')->nullable()->after('department');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['salary', 'employee_id', 'position', 'department', 'join_date']);
        });
    }
};