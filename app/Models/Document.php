<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
    'title',
    'poste',
    'file_name',
    'file_path',
    'file_size',
    'user_id'
];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    // Accesseur pour formater la taille du fichier
    public function getFormattedFileSizeAttribute()
    {
        $bytes = $this->file_size;
        
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
    public function user()
{
    return $this->belongsTo(User::class);
}

}