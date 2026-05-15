<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\GrupoAula;
use Illuminate\Auth\Access\HandlesAuthorization;

class GrupoAulaPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:GrupoAula');
    }

    public function view(AuthUser $authUser, GrupoAula $grupoAula): bool
    {
        return $authUser->can('View:GrupoAula');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:GrupoAula');
    }

    public function update(AuthUser $authUser, GrupoAula $grupoAula): bool
    {
        return $authUser->can('Update:GrupoAula');
    }

    public function delete(AuthUser $authUser, GrupoAula $grupoAula): bool
    {
        return $authUser->can('Delete:GrupoAula');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:GrupoAula');
    }

    public function restore(AuthUser $authUser, GrupoAula $grupoAula): bool
    {
        return $authUser->can('Restore:GrupoAula');
    }

    public function forceDelete(AuthUser $authUser, GrupoAula $grupoAula): bool
    {
        return $authUser->can('ForceDelete:GrupoAula');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:GrupoAula');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:GrupoAula');
    }

    public function replicate(AuthUser $authUser, GrupoAula $grupoAula): bool
    {
        return $authUser->can('Replicate:GrupoAula');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:GrupoAula');
    }

}