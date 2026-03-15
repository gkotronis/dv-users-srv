<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DvUserRoleMap extends Model
{
    protected $table = 'dv_user_role';

    const CREATED_AT = 'date_created';
    const UPDATED_AT = 'last_changed';

    protected $fillable = [
        'dv_user_id',
        'dv_role_id'
    ];
}
