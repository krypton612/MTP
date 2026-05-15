<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Colegio;
use Illuminate\Auth\Access\HandlesAuthorization;

class ColegioPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Colegio');
    }

    public function view(AuthUser $authUser, Colegio $colegio): bool
    {
        return $authUser->can('View:Colegio');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Colegio');
    }

    public function update(AuthUser $authUser, Colegio $colegio): bool
    {
        return $authUser->can('Update:Colegio');
    }

    public function delete(AuthUser $authUser, Colegio $colegio): bool
    {
        return $authUser->can('Delete:Colegio');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Colegio');
    }

    public function restore(AuthUser $authUser, Colegio $colegio): bool
    {
        return $authUser->can('Restore:Colegio');
    }

    public function forceDelete(AuthUser $authUser, Colegio $colegio): bool
    {
        return $authUser->can('ForceDelete:Colegio');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Colegio');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Colegio');
    }

    public function replicate(AuthUser $authUser, Colegio $colegio): bool
    {
        return $authUser->can('Replicate:Colegio');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Colegio');
    }

}