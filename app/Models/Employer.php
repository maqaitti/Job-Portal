<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    use HasFactory;

    protected $guarded = [];

     public function jobs(){
        return $this->hasMany(Job::class,'job_listing_id');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function applicants(){
        return $this->belongsTo(Applicant::class);
    }
}
