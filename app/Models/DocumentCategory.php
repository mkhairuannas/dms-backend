<?php

namespace App\Models;

use App\Models\Document as ModelsDocument;
use Dom\Document;
use Illuminate\Database\Eloquent\Model;

class DocumentCategory extends Model
{
    protected $table = 'documents_category';
    protected $fillable = ['title', 'description'];

    public function documents(){
        return $this->hasMany(ModelsDocument::class, 'category_id');
    }

}
