<?php

namespace App\Policies;

use App\Models\JOBSMODEL;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class JobPolicy
{
    publlic function edit(User $user, JOBSMODEL $job)
    {

         return $job->employer->user->is($user);

    }
}