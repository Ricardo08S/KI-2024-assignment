<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rc4 extends Model
{
    use HasFactory;
    
    protected $table = 'rc4';

    protected $fillable = [
        'first_name',
        'last_name',
        'nik',
        'id_card',
        'document_file',
        'video_file',
        'key',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
