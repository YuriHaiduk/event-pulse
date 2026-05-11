<?php

declare(strict_types=1);

use ClickHouse\Laravel\Schema\Blueprint as ClickHouseBlueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'clickhouse';

    public function up(): void
    {
        Schema::connection('clickhouse')->create('events', function (ClickHouseBlueprint $table): void {
            $table->uuid('event_id');

            $table->unsignedBigInteger('project_id');

            // 0 by default
            $table->unsignedBigInteger('user_id');

            $table->string('session_id');

            $table->text('event_name')->lowCardinality();

            $table->string('url');
            $table->string('referrer');
            $table->string('user_agent');
            $table->string('ip');

            // 0 by default
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('order_id');

            // 0 by default
            $table->double('amount');

            $table->text('currency')->lowCardinality();

            // 0 by default
            $table->unsignedSmallInteger('status_code');

            $table->string('properties');

            $table->dateTime('occurred_at');

            $table->engine('MergeTree()');
            $table->partitionBy('toYYYYMM(occurred_at)');
            $table->orderBy(['project_id', 'event_name', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::connection('clickhouse')->dropIfExists('events');
    }
};
