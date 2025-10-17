<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceDurationModel extends Model
{
    protected $table = 'services_durations';
    protected $fillable = ['duration', 'service_id'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(ServiceModel::class);
    }
}
