
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('campaign_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('campaign_id')
                  ->unique()
                  ->constrained()
                  ->cascadeOnDelete();

            $table->text('result_description');

            $table->decimal('collected_amount', 10, 2)->default(0);

            $table->string('evidence_file')->nullable();

            $table->date('published_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('campaign_results');
    }
};
