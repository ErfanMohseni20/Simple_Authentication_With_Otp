<?php

use App\Enums\SmsOtpReason;
use App\Enums\SmsReason;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('otp_sms', function (Blueprint $table) {
            $table->id();
            $table->string('mobile' , 11);
            $table->integer('otp_code');
            $table->text('text');
            $table->tinyInteger('status')->comment('1 => success , 2 => failed ');
            $table->enum('reason' ,SmsOtpReason::options())->default(SmsOtpReason::DEFAULT);
            $table->string('provider_response' , 250)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_sms');
    }
};
