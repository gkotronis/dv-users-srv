<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class DvUser extends Model
{
    protected $table = 'dv_users';

    const CREATED_AT = 'date_created';
    const UPDATED_AT = 'last_changed';

    protected $fillable = [
        'name',
        'username',
        'password',
        'email',
        'is_active',
        'wp_users_ID'
    ];

    public function roles()
    {
        // Support both migrated and legacy pivot schemas.
        $userPivotKey = Schema::hasColumn('dv_user_role', 'dv_user_id') ? 'dv_user_id' : 'dv_users_id';
        $rolePivotKey = Schema::hasColumn('dv_user_role', 'dv_role_id') ? 'dv_role_id' : 'dv_users_roles_id';

        return $this->belongsToMany(
            DvUserRole::class,
            'dv_user_role',
            $userPivotKey,
            $rolePivotKey
        );
    }
}