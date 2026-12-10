
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

            $table->foreignId('association_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('title');
            $table->text('description');

            $table->decimal('target_amount', 10, 2);

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->string('image')->nullable();

            $table->enum('status', [
                'draft',
                'active',
                'completed',
                'cancelled'
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('campaigns');
    }
};
