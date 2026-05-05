<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->string('ar_title')->index('ar_title');
            $table->string('en_title')->index('en_title');
            $table->boolean('status')->default(1);
            $table->integer('category_id')->nullable()->index('page_category_id_foreign');
            $table->string('ar_description', 1000)->nullable();
            $table->string('en_description', 1000)->nullable();
            $table->string('url')->nullable();
            $table->string('img')->nullable();
            $table->string('bg')->nullable();
            $table->date('date')->nullable();
            $table->string('client')->nullable();
            $table->integer('views')->default(0);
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
        Schema::dropIfExists('projects');
    }
}
