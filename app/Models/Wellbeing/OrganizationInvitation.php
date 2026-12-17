<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Model;

class OrganizationInvitation extends Model
{
    protected $table = 'organization_invitations';
    protected $fillable = ['organization_id', 'email', 'role', 'department_id', 'token_hash', 'status', 'invited_by', 'expires_at', 'accepted_at'];
    protected $casts = ['expires_at' => 'datetime', 'accepted_at' => 'datetime'];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function inviter()
    {
        return $this->belongsTo(\App\Models\User::class, 'invited_by');
    }
}
