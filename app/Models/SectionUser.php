<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionUser extends Model
{
    protected $table = 'section_user';

    protected $fillable = ['user_id', 'section'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
