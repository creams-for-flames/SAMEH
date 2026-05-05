<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->string('ar_title')->index('ar_title');
            $table->string('en_title')->index('en_title');
            $table->string('ar_slogan')->nullable();
            $table->string('en_slogan')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('category_id')->nullable()->index('page_category_id_foreign');
            $table->string('ar_description', 1000)->nullable();
            $table->string('en_description', 1000)->nullable();
            $table->string('url')->nullable();
            $table->string('img')->nullable();
            $table->string('bg')->nullable();
            $table->string('icon')->nullable();
            $table->integer('views')->default(0);
            $table->integer('user_id')->default(0)->index('user_id_foreign');
            $table->integer('parent_id')->nullable()->index('page_id_foreign');
            $table->integer('deleter_id')->nullable();
            $table->tinyInteger('show_side_menu')->default(0);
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
        Schema::dropIfExists('pages');
    }
}
