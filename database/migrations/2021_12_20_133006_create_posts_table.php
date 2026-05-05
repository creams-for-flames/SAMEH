<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->string('ar_title')->index('ar_title');
            $table->string('en_title')->index('en_title');
            $table->boolean('status')->default(1);
            $table->string('caption')->nullable();
            $table->string('img')->nullable();
            $table->string('img_caption')->nullable();
            $table->string('ar_description', 1000)->nullable();
            $table->string('en_description', 1000)->nullable();
            $table->integer('category_id')->index('post_category_id_foreign');
            $table->tinyInteger('featured')->default(0);
            $table->integer('views')->default(0);
            $table->integer('user_id')->default(0)->index('user_id_foreign');
            $table->integer('deleter_id')->nullable();
            $table->integer('edits')->default(0);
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
        Schema::dropIfExists('posts');
    }
}
