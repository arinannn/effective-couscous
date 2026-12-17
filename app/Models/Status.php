<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    /** Статусы из ТЗ (порядок = порядок в списке) */
    public const NEW = 'новая';
 
    public const TITLES = ['новая', 'подтверждена', 'приём состоялся', 'отменена'];
 
    /** @return HasMany<Order, $this> */
    public function orders():HasMany
    {
        return $this->hasMany(Order::class);
    }
}
