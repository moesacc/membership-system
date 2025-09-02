<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Member extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'gender',
        'dob',
        'email',
        'contact_no',
        'emergency_no',
        'address',
        'other_info',
        'role',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
        ];
    }

    public function membershipInfos(): BelongsToMany
    {
        return $this->belongsToMany(MembershipInfo::class);
    }

    public function membershipDetailInfos(): BelongsToMany
    {
        return $this->belongsToMany(MembershipDetailInfo::class);
    }

    public function dailyWorkoutProgressTrackings(): BelongsToMany
    {
        return $this->belongsToMany(DailyWorkoutProgressTracking::class);
    }
}
