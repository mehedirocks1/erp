<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void {
        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->enum('type', ['raw','packaging','finished','other'])->index();
            $t->string('name')->index();
            $t->string('code')->unique();
            $t->string('unit', 50)->default('KG');

            $t->double('pack_capacity')->nullable();
            $t->string('pack_name')->nullable();
            $t->double('pack_ratio')->nullable();
            $t->string('bulk_pack_name')->nullable();
            $t->string('bulk_pack_unit')->nullable();
            $t->double('bulk_pack_ratio')->nullable();

            $t->double('trade_price')->default(0);
            $t->double('avg_price')->default(0);
            $t->double('retail_price')->default(0);
            $t->double('reorder_label')->default(0);
            $t->double('stock_avg_price', 11, 2)->default(0);

            $t->boolean('is_active')->default(true)->index();

            $t->foreignId('group_id')->nullable()->constrained('item_groups')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
