<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    public static function available(): Collection
    {
        return static::query()->where('status', 'active')
            ->orderBy('name')->orderBy('period')
            ->get(['id', 'name', 'period', 'period_label', 'price']);
    }
}
