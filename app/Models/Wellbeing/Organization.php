<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Organization extends Model
{
    use HasFactory;

    protected $table = 'organizations';

    protected $fillable = [
        'name',
        'slug',
        'email',
        'status',
    ];

    public function departments()
    {
        return $this->hasMany(Department::class, 'organization_id');
    }

    public function members()
    {
        return $this->hasMany(OrganizationMember::class, 'organization_id');
    }

    public function checkins()
    {
        return $this->hasMany(WellbeingCheckin::class, 'organization_id');
    }

    public function programs()
    {
        return $this->hasMany(WellbeingProgram::class, 'organization_id');
    }

    public function invitations()
    {
        return $this->hasMany(OrganizationInvitation::class, 'organization_id');
    }
}
