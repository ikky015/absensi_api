<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendanceConfigsTable extends Migration
{
    public function up()
    {
        Schema::create('attendance_configs', function (Blueprint $table) {
            $table->id();            
            $table->decimal('office_latitude', 10, 8);
            $table->decimal('office_longitude', 11, 8);
            $table->decimal('radius', 5, 2);
            $table->time('check_in_start_time');
            $table->time('check_in_end_time');
            $table->time('check_out_start_time');
            $table->time('check_out_end_time');
            $table->time('late_threshold_time'); // Batas awal terlambat (misal: 08:00)
            $table->integer('late_1_30_minutes')->default(3); // Potongan 1-30 menit terlambat
            $table->integer('late_31_60_minutes')->default(6); // Potongan 31-60 menit terlambat
            $table->integer('late_61_90_minutes')->default(8); // Potongan 61-90 menit terlambat
            $table->integer('late_over_90_minutes')->default(10); // Potongan >90 menit terlambat
            $table->integer('early_checkout_percentage')->default(5); // Potongan pulang lebih cepat
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendance_configs');
    }
}