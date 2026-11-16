<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user')) {
            if (Schema::hasTable('users')) {
                Schema::rename('users', 'user');
            } else {
                Schema::create('user', function (Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('username')->unique();
                    $table->string('email')->unique();
                    $table->timestamp('email_verified_at')->nullable();
                    $table->string('password');
                    $table->rememberToken();
                    $table->timestamps();
                });
            }
        }

        if (! Schema::hasColumn('user', 'username')) {
            Schema::table('user', function (Blueprint $table) {
                $table->string('username')->nullable()->unique();
            });
        }

        if (! Schema::hasColumn('user', 'email_verified_at')) {
            Schema::table('user', function (Blueprint $table) {
                $table->timestamp('email_verified_at')->nullable();
            });
        }

        if (! Schema::hasColumn('user', 'remember_token')) {
            Schema::table('user', function (Blueprint $table) {
                $table->rememberToken();
            });
        }
    }

    public function down(): void
    {
        // Keep account data intact when rolling back application migrations.
    }
};
