<?php

namespace App\Models;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class JOBSMODEL extends Model
{
   use HasFactory;
   protected $table = 'job_listning';

   protected $guarded = [];

   public function employer()
   {
       return $this->belongsTo(Employer::class);
   }

 public function tags()
{
    return $this->belongsToMany(Tag::class, 'job_tag', 'job_listning_id', 'tag_id');
}

}
