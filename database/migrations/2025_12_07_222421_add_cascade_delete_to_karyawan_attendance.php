<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddCascadeDeleteToKaryawanAttendance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Tambahkan constraint cascade untuk karyawans -> users
        Schema::table('karyawans', function (Blueprint $table) {
            // Hapus foreign key constraint yang ada (jika ada)
            $table->dropForeign(['user_id']);
            
            // Tambahkan foreign key dengan cascade delete
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });

        // 2. Tambahkan constraint cascade untuk attendances -> users
        Schema::table('attendances', function (Blueprint $table) {
            // Hapus foreign key constraint yang ada (jika ada)
            $table->dropForeign(['user_id']);
            
            // Tambahkan foreign key dengan cascade delete
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });

        // 3. Tambahkan constraint cascade untuk salary_deductions
        if (Schema::hasTable('salary_deductions')) {
            Schema::table('salary_deductions', function (Blueprint $table) {
                // Hapus foreign key constraint yang ada (jika ada)
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Exception $e) {
                    // Foreign key mungkin tidak ada
                }
                
                try {
                    $table->dropForeign(['attendance_id']);
                } catch (\Exception $e) {
                    // Foreign key mungkin tidak ada
                }

                // Tambahkan foreign key dengan cascade delete untuk user_id
                $table->foreign('user_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('cascade')
                      ->onUpdate('cascade');

                // Constraint untuk attendance_id
                $table->foreign('attendance_id')
                      ->references('id')
                      ->on('attendances')
                      ->onDelete('cascade')
                      ->onUpdate('cascade');
            });
        }

        // 4. Tambahkan constraint cascade untuk pengajuans
        if (Schema::hasTable('pengajuans')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                // Hapus foreign key constraint yang ada (jika ada)
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Exception $e) {
                    // Foreign key mungkin tidak ada
                }

                // Tambahkan foreign key dengan cascade delete
                $table->foreign('user_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('cascade')
                      ->onUpdate('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Kembalikan ke constraint tanpa cascade
        Schema::table('karyawans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
        });

        if (Schema::hasTable('salary_deductions')) {
            Schema::table('salary_deductions', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->foreign('user_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('restrict')
                      ->onUpdate('cascade');
                
                $table->dropForeign(['attendance_id']);
                $table->foreign('attendance_id')
                      ->references('id')
                      ->on('attendances')
                      ->onDelete('restrict')
                      ->onUpdate('cascade');
            });
        }

        if (Schema::hasTable('pengajuans')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->foreign('user_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('restrict')
                      ->onUpdate('cascade');
            });
        }
    }
}