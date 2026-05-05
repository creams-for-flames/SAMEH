<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitments', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->string('ar_title')->index('ar_title');
            $table->string('en_title')->index('en_title');
            $table->string('ar_career_field');
            $table->string('en_career_field');
            $table->enum('time_type',['parttime','fulltime','project'])->default('fulltime');
            $table->string('city');
            $table->boolean('status')->default(1);
            $table->string('ar_description', 1000)->nullable();
            $table->string('en_description', 1000)->nullable();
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
        Schema::dropIfExists('recruitments');
    }
}
