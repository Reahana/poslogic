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
        Schema::create('subcategories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('subcategoryName');
            $table->string('slug');
            $table->integer('category_id');
            $table->text('image')->nullable();
            $table->string('meta_title', 191)->nullable();
            $table->longText('meta_description')->nullable();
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
        Schema::dropIfExists('subcategories');
    }
};
