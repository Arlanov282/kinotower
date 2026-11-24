<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Таблица users создаётся миграцией по умолчанию (0001_01_01_000000_create_users_table).
 * Здесь приводим её к структуре из задания:
 * id, fio, birthday, gender_id, email, password, timestamps, softDeletes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['name', 'email_verified_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('fio', 150)->after('id');
            $table->date('birthday')->nullable()->after('fio');
            $table->foreignId('gender_id')->after('birthday')->constrained('genders');
            $table->string('email', 50)->change();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['gender_id']);
            $table->dropColumn(['fio', 'birthday', 'gender_id', 'deleted_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->timestamp('email_verified_at')->nullable()->after('email');
            $table->string('email')->change();
        });
    }
};
