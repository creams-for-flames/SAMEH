<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->tinyInteger('status')->nullable()->default(0);
            $table->string('ar_title')->nullable()->index('ar_title');
            $table->string('en_title')->nullable()->index('en_title');
            $table->string('ar_slogan')->nullable();
            $table->string('ar_slogan')->nullable();
            $table->string('ar_description', 1000)->nullable();
            $table->string('en_description', 1000)->nullable();
            $table->string('slug')->nullable();
            $table->string('type')->nullable();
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
        Schema::dropIfExists('categories');
    }
}
