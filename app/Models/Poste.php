<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Poste extends Model
{
    use HasFactory;

    protected $fillable = ['nom'];

    // ✅ Un poste possède plusieurs documents
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}

