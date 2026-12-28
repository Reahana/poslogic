<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            // $table->string('name_bn');
            $table->string('slug');
            $table->string('image')->nullable()->default('public/uploads/category/default.png');
            $table->tinyInteger('status');
            $table->timestamps();
            $table->string('image_alt')->nullable();
            $table->string('meta_title', 191)->nullable();
            $table->text('meta_description')->nullable();
            $table->longText('page_content')->nullable();
            $table->string('meta_robots', 50)->default('index,follow');
            $table->string('canonical_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('brands');
    }
};
