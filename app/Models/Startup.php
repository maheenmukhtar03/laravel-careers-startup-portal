<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Startup extends Model
{
    use HasFactory;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'startup';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'email',
        'phone',
        'gender',
        'level_of_education',
        'institute_name',
        'linkedin',
        'startup_name',
        'product_name',
        'website',
        'vertical',
        'other_vertical',
        'founding_year',
        'current_stage',
        'description',
        'problem_statement',
        'solution_description',
        'revenue',
        'declaration',
        'created_by',
        'updated_by',
    ];

    public function institute()
    {
        return $this->belongsTo(Institute::class, 'institute_name'); // assuming institute_name stores the institute ID
    }

    public function documents()
    {
        return $this->hasMany(StartupDocument::class, 'startup_id');
    }
}
