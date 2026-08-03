<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminRole extends Model
{
    protected $fillable = ['name', 'slug'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'admin_role_permission');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function hasPermission($slug)
    {
        if ($this->slug === 'super-admin') {
            return true; // Super Admin er sob permission auto
        }

        return $this->permissions()->where('slug', $slug)->exists();
    }
}
