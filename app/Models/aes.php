<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class aes extends Model
{
    use HasFactory;

    protected $table = 'aes';

    protected $fillable = [
        'first_name',
        'last_name',
        'nik',
        'id_card',
        'document_file',
        'video_file',
        'key',
        'iv',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
