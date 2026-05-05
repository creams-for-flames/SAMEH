<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('nationality');
            $table->string('email');
            $table->integer('mobile');
            $table->date('birth_date');
            $table->enum('gender',['male','female'])->nullable();
            $table->string('qualification');
            $table->string('job_title');
            $table->string('specialization');
            $table->string('cv_file')->nullable();
            $table->string('cv_link');
            $table->integer('experience')->default(0);
            $table->integer('category_id')->index('application_category_id_foreign');
            $table->tinyInteger('seen')->default(0);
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
        Schema::dropIfExists('applications');
    }
}
