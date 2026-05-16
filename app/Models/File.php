<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{

    public $fillable = [
        'id',
        'name',
        'isFile',
        'parent_id',
    ];

    public function parentFile() {
        return $this->belongsTo(File::class, 'parent_id');
    }

}
