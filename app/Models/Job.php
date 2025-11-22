<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;
    protected $table='job_listings';
    protected $fillable = ['title', 'salary', 'employer_id', 'user_id'];

    public function employer(){
        return $this->belongsTo(Employer::class);
    }
    public function tags(){
        return $this->belongsToMany(Tag::class, foreignPivotKey: "job_listing_id");
    }
    public function user()
{
    return $this->belongsTo(User::class);
}
public function applicants(){
        return $this->hasMany(Applicant::class,'job_listing_id');
    }
}
