<?php

declare(strict_types=1);

namespace App\Models\ClickHouse;

use ClickHouse\Laravel\Eloquent\Model;

final class Event extends Model
{
    protected $connection = 'clickhouse';

    protected $table = 'events';

    public $timestamps = false;

    protected $guarded = [];
}
