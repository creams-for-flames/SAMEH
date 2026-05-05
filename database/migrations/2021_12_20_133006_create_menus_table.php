<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->tinyInteger('status')->nullable()->default(0);
            $table->string('title')->nullable()->index('title');
            $table->integer('user_id')->index('category_user_id_foreign');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('deleter_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menus');
    }
}
