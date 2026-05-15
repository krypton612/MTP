<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PlanCurricular;
use Illuminate\Auth\Access\HandlesAuthorization;

class PlanCurricularPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PlanCurricular');
    }

    public function view(AuthUser $authUser, PlanCurricular $planCurricular): bool
    {
        return $authUser->can('View:PlanCurricular');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PlanCurricular');
    }

    public function update(AuthUser $authUser, PlanCurricular $planCurricular): bool
    {
        return $authUser->can('Update:PlanCurricular');
    }

    public function delete(AuthUser $authUser, PlanCurricular $planCurricular): bool
    {
        return $authUser->can('Delete:PlanCurricular');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PlanCurricular');
    }

    public function restore(AuthUser $authUser, PlanCurricular $planCurricular): bool
    {
        return $authUser->can('Restore:PlanCurricular');
    }

    public function forceDelete(AuthUser $authUser, PlanCurricular $planCurricular): bool
    {
        return $authUser->can('ForceDelete:PlanCurricular');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PlanCurricular');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PlanCurricular');
    }

    public function replicate(AuthUser $authUser, PlanCurricular $planCurricular): bool
    {
        return $authUser->can('Replicate:PlanCurricular');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PlanCurricular');
    }

}