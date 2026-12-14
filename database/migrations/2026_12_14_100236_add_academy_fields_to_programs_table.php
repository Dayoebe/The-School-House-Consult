<?php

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
        Schema::table('programs', function (Blueprint $table) {
            $table->string('cohort', 80)->nullable()->after('duration');
            $table->string('delivery_mode', 80)->nullable()->after('cohort');
            $table->date('starts_on')->nullable()->after('delivery_mode');
            $table->date('ends_on')->nullable()->after('starts_on');
            $table->string('session_schedule', 180)->nullable()->after('ends_on');
            $table->unsignedInteger('investment_amount')->nullable()->after('session_schedule');
            $table->string('facilitator_name', 160)->nullable()->after('investment_amount');
            $table->string('facilitator_title', 180)->nullable()->after('facilitator_name');
            $table->boolean('dates_confirmed')->default(false)->after('facilitator_title');
            $table->boolean('registrations_open')->default(false)->after('dates_confirmed');
            $table->string('seo_title')->nullable()->after('registrations_open');
            $table->text('seo_description')->nullable()->after('seo_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn([
                'cohort', 'delivery_mode', 'starts_on', 'ends_on', 'session_schedule',
                'investment_amount', 'facilitator_name', 'facilitator_title', 'dates_confirmed',
                'registrations_open', 'seo_title', 'seo_description',
            ]);
        });
    }
};
