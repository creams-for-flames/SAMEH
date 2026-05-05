<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFaqTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('faq', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->tinyInteger('status')->nullable()->default(0);
            $table->string('title')->nullable()->index('title');
            $table->mediumText('body')->nullable();
            $table->integer('category_id')->nullable()->default(0);
            $table->integer('user_id')->default(0)->index('user_id_foreign');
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
        Schema::dropIfExists('faq');
    }
}
