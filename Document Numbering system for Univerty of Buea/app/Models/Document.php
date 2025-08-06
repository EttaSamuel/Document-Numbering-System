<?php

namespace App\Models;

use App\Models\Department;
use App\Services\ReferenceNumberService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'reference_number', 'department_id',];


    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
