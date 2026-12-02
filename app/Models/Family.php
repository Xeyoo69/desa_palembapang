<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['family_card_number', 'head_of_family_name', 'address', 'rt', 'rw'])]
class Family extends Model
{
    use SoftDeletes;

    public function members(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function residents(): BelongsToMany
    {
        return $this->belongsToMany(Resident::class, 'family_members')->withPivot('relationship')->withTimestamps();
    }
}
