<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['service_id', 'tracking_code', 'applicant_name', 'phone', 'notes', 'status'])]
class ServiceRequest extends Model
{
    use SoftDeletes;

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
