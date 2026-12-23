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
        Schema::create('childcategories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('childcategoryName', 255)->default('text');
            $table->string('slug', 255)->default('text');
            $table->integer('subcategory_id')->unsigned()->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();       // CHANGED: বানান ঠিক
            $table->tinyInteger('status');

            // NEW: SEO fields (একসাথে)
            $table->string('h1_title')->nullable();
            $table->string('focus_keyword', 150)->nullable();
            $table->longText('meta_keyword')->nullable();
            $table->text('secondary_keywords')->nullable();
            $table->longText('page_content')->nullable();
            $table->string('meta_robots', 50)->default('index,follow');
            $table->string('canonical_url')->nullable();
            $table->string('og_image')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('childcategories');
    }
};
