<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingHistoriesTable extends Migration
{
    public function up()
    {
        Schema::create('billing_histories', function (Blueprint $table) {
            $table->bigIncrements('billing_id');
            $table->date('billing_date')->nullable();
            $table->decimal('amount_due', 10, 2)->default(0);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->string('status')->nullable();
            $table->date('due_date')->nullable();
            $table->unsignedBigInteger('subscription_id');
            $table->timestamps();

            $table->foreign('subscription_id')->references('subscription_id')->on('subscriptions')->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('billing_histories');
    }
}
