<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;
    protected $table= 'documents';
    protected $with = ['category', 'department', 'uploader'];
    protected $fillable = [
        'title',
        'description',
        'file_name',
        'file_type',
        'category_id',
        'department_id',
        'uploaded_by',
        'access_level',
    ];

    public function category(){
        return $this->belongsTo(DocumentCategory::class,'category_id');
    }
    public function department(){
        return $this->belongsTo(Department::class, 'department_id');
    }
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
