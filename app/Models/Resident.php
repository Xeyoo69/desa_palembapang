<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nik', 'family_card_number', 'full_name', 'gender', 'birth_place', 'birth_date', 'address', 'rt', 'rw', 'religion', 'education', 'occupation', 'marital_status', 'status'])]
class Resident extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    public function families(): BelongsToMany
    {
        return $this->belongsToMany(Family::class, 'family_members')->withPivot('relationship')->withTimestamps();
    }
}
