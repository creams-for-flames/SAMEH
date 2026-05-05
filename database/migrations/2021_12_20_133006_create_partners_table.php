<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->string('name')->nullable()->index('name');
            $table->tinyInteger('status')->nullable()->default(0);
            $table->string('img')->nullable();
            $table->integer('user_id')->index('author_user_id_foreign');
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
        Schema::dropIfExists('partners');
    }
}
