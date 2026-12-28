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
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');                                   // 1
            $table->string('name');                                        // 2
            $table->string('slug');                                        // 3
            $table->integer('category_id');                                // 4
            $table->integer('subcategory_id')->nullable();                 // 5
            $table->integer('childcategory_id')->nullable();               // 6
            $table->integer('brand_id')->nullable();                       // 7
            $table->string('product_code', 155)->nullable()->unique();     // 8
            $table->integer('purchase_price')->nullable()->default(0);     // 9
            $table->integer('old_price')->nullable();                      // 10
            $table->integer('new_price');                                  // 11
            $table->integer('stock');                                      // 12
            $table->string('pro_unit', 191)->nullable();                   // 13
            $table->string('pro_video')->nullable();                       // 14
            $table->longText('description')->nullable();                   // 15
            $table->text('meta_description')->nullable();                  // 16
            $table->tinyInteger('topsale')->nullable();                    // 17
            $table->tinyInteger('flashsale')->nullable();                  // 18
            $table->tinyInteger('feature_product')->nullable();            // 19
            $table->integer('campaign_id')->nullable();                    // 20
            $table->tinyInteger('status');                                 // 21
            $table->string('sold')->nullable();                            // 22
            $table->text('note')->nullable();                              // 23
            $table->timestamps();                                          // 24, 25

            // NEW: SEO ও প্রোডাক্টের নতুন ফিল্ড (একসাথে)
            $table->string('meta_title', 191)->nullable();                 // 26
            $table->string('h1_title')->nullable();                        // 27
            $table->string('model_no', 100)->nullable();                   // 28
            $table->string('mpn', 100)->nullable();                        // 29
            $table->string('gtin', 20)->nullable();                        // 30
            $table->string('warranty', 100)->nullable();                   // 31
            $table->string('delivery_info')->nullable();                   // 32
            $table->string('installation_info')->nullable();               // 33
            $table->string('service_info')->nullable();                    // 34
            $table->boolean('call_for_price')->default(0);                 // 35
            $table->string('availability_status', 20)->nullable();         // 36
            $table->text('short_description')->nullable();                 // 37
            $table->json('specifications')->nullable();                    // 38
            $table->json('features')->nullable();                          // 39
            $table->json('benefits')->nullable();                          // 40
            $table->text('meta_keyword')->nullable();                      // 41
            $table->string('focus_keyword', 150)->nullable();              // 42
            $table->text('secondary_keywords')->nullable();                // 43
            $table->string('meta_robots', 50)->default('index,follow');    // 44
            $table->string('canonical_url')->nullable();                   // 45
            $table->string('og_image')->nullable();                        // 46
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
