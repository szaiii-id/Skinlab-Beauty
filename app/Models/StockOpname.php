<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    protected $guarded = ['id'];

    public function items()
    {
        return $this->hasMany(StockOpnameItem::class);
    }
}
