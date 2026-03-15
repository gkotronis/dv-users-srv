<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DvUserRole extends Model
{
    protected $table = 'dv_roles';

    const CREATED_AT = 'date_created';
    const UPDATED_AT = 'last_changed';

    protected $fillable = [
        'name',
        'is_active'
    ];
}