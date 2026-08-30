<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    # Comment - User
    # a comment belongs to a user
    # to get the info of the owner of the comment
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
