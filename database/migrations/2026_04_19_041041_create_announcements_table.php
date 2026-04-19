<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnouncementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->bigIncrements('id');

            //for this maybe the announcement is just for one people or normal is for everybody
            $table->enum('type', ['normal', 'special'])->default('normal');
            //for this maybe in this system there got diff langauge can be diff type of the announcement
            $table->string('language')->nullable();
            // announcement content
            $table->text('description')->nullable();

            $table->boolean('status')->default(1);
            //created by which admin
            $table->unsignedBigInteger('admin_id')->nullable();

            $table->timestamps();

            // $table->foreign('admin_id')->references('id')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('announcements');
    }
}
