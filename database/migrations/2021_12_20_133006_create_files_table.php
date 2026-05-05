<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('original_name')->nullable()->index('desc');
            $table->unsignedInteger('status')->nullable()->default('1');
            $table->integer('user_id')->default(0)->index('user_id_foreign');
            $table->string('path')->nullable();
            $table->bigInteger('size')->nullable()->default(0);
            $table->string('ext')->nullable();
            $table->string('type')->nullable();
            $table->integer('deleter_id')->nullable();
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
        Schema::dropIfExists('files');
    }
}
