<?php

namespace App\Models;

use App\Models\Document as ModelsDocument;
use Dom\Document;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
    ];//

    // Relationship
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function documents(){
        return $this->hasMany(ModelsDocument::class);
    }
}
