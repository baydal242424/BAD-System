<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRenewalNotificationsTable extends Migration
{
    public function up()
    {
        Schema::create('renewal_notifications', function (Blueprint $table) {
            $table->bigIncrements('notification_id');
            $table->unsignedBigInteger('subscription_id');
            $table->dateTime('notification_date')->nullable();
            $table->string('status')->nullable();
            $table->unsignedBigInteger('sent_by')->nullable();
            $table->timestamps();

            $table->foreign('subscription_id')->references('subscription_id')->on('subscriptions')->cascadeOnDelete();
            $table->foreign('sent_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('renewal_notifications');
    }
}
