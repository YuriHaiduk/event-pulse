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
            $table->unsignedBigInteger('user_id');

            $table->text('session_id');

            $table->text('event_name')->lowCardinality();

            $table->text('url');
            $table->text('referrer');
            $table->text('user_agent');
            $table->text('ip');

            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('order_id');
            $table->double('amount');

            $table->text('currency')->lowCardinality();

            $table->unsignedSmallInteger('status_code');

            $table->text('properties');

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
