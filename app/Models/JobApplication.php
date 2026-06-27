<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = ['job_listing_id', 'applicant_name', 'email', 'phone', 'resume_path', 'cover_letter', 'status'];

    public function jobListing()
    {
        return $this->belongsTo(JobListing::class);
    }
}
