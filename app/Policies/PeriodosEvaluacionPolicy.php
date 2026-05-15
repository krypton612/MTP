<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PeriodosEvaluacion;
use Illuminate\Auth\Access\HandlesAuthorization;

class PeriodosEvaluacionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PeriodosEvaluacion');
    }

    public function view(AuthUser $authUser, PeriodosEvaluacion $periodosEvaluacion): bool
    {
        return $authUser->can('View:PeriodosEvaluacion');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PeriodosEvaluacion');
    }

    public function update(AuthUser $authUser, PeriodosEvaluacion $periodosEvaluacion): bool
    {
        return $authUser->can('Update:PeriodosEvaluacion');
    }

    public function delete(AuthUser $authUser, PeriodosEvaluacion $periodosEvaluacion): bool
    {
        return $authUser->can('Delete:PeriodosEvaluacion');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PeriodosEvaluacion');
    }

    public function restore(AuthUser $authUser, PeriodosEvaluacion $periodosEvaluacion): bool
    {
        return $authUser->can('Restore:PeriodosEvaluacion');
    }

    public function forceDelete(AuthUser $authUser, PeriodosEvaluacion $periodosEvaluacion): bool
    {
        return $authUser->can('ForceDelete:PeriodosEvaluacion');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PeriodosEvaluacion');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PeriodosEvaluacion');
    }

    public function replicate(AuthUser $authUser, PeriodosEvaluacion $periodosEvaluacion): bool
    {
        return $authUser->can('Replicate:PeriodosEvaluacion');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PeriodosEvaluacion');
    }

}