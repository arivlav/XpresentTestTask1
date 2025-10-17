<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceModel extends Model
{
    protected $table = 'services';
    protected $fillable = ['name'];

    public function bookings(): HasMany
    {
        return $this->hasMany(BookingModel::class);
    }

    public function serviceDuration(): HasMany
    {
        return $this->hasMany(ServiceDurationModel::class, 'service_id');
    }
}
