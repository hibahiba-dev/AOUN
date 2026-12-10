
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('association_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->date('subscription_date');

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->timestamps();

            $table->unique(['user_id', 'association_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
};
