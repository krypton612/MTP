<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CursoPlan;
use Illuminate\Auth\Access\HandlesAuthorization;

class CursoPlanPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CursoPlan');
    }

    public function view(AuthUser $authUser, CursoPlan $cursoPlan): bool
    {
        return $authUser->can('View:CursoPlan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CursoPlan');
    }

    public function update(AuthUser $authUser, CursoPlan $cursoPlan): bool
    {
        return $authUser->can('Update:CursoPlan');
    }

    public function delete(AuthUser $authUser, CursoPlan $cursoPlan): bool
    {
        return $authUser->can('Delete:CursoPlan');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CursoPlan');
    }

    public function restore(AuthUser $authUser, CursoPlan $cursoPlan): bool
    {
        return $authUser->can('Restore:CursoPlan');
    }

    public function forceDelete(AuthUser $authUser, CursoPlan $cursoPlan): bool
    {
        return $authUser->can('ForceDelete:CursoPlan');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CursoPlan');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CursoPlan');
    }

    public function replicate(AuthUser $authUser, CursoPlan $cursoPlan): bool
    {
        return $authUser->can('Replicate:CursoPlan');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CursoPlan');
    }

}