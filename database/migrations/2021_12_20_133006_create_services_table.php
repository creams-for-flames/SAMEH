<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->string('title')->nullable()->index('title');
            $table->string('caption')->nullable();
            $table->mediumText('description')->nullable();
            $table->text('icon')->nullable();
            $table->string('img', 100)->nullable();
            $table->tinyInteger('status')->nullable();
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
        Schema::dropIfExists('services');
    }
}
