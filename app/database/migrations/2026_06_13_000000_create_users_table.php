<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nickname')->unique()->nullable();
            $table->string('email')->unique();
            $table->string('phone')->unique()->nullable();
            $table->string('password');
            $table->string('salt', 128)->nullable();

            // profile fields
            $table->string('real_name')->nullable();
            $table->text('bio')->nullable();
            $table->string('contact')->nullable();
            $table->text('note')->nullable();

            // roles and flags
            $table->string('role')->default('user'); // owner, admin, user, untrusted
            $table->boolean('banned')->default(false);
            $table->boolean('must_change_password')->default(false);
            $table->boolean('untrusted')->default(false);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
