
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('campaign_result_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('campaign_result_id')
                ->constrained('campaign_results')
                ->cascadeOnDelete();

            $table->string('image_path');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('campaign_result_images');
    }
};
