<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('password')->nullable();
            $table->string('status')->nullable();
            $table->string('email')->nullable();
            $table->enum('type', ['developer', 'admin'])->default('admin');
            $table->string('img')->nullable();
            $table->string('remember_token')->nullable();
            $table->integer('user_id')->default(0)->index('user_id_foreign');
            $table->integer('deleter_id')->nullable();
            $table->integer('role_id')->index('role_id_foreign');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
