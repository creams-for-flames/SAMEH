<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('links', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->integer('menu_id')->default(0);
            $table->integer('parent_id')->default(0);
            $table->string('ar_title')->nullable();
            $table->string('en_title')->nullable();
            $table->string('link')->nullable();
            $table->string('custom')->nullable();
            $table->text('icon')->nullable();
            $table->string('target')->nullable();
            $table->integer('user_id')->default(0)->index('user_id_foreign');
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
        Schema::dropIfExists('links');
    }
}
