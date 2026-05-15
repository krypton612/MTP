<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProfesorGrupo;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProfesorGrupoPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProfesorGrupo');
    }

    public function view(AuthUser $authUser, ProfesorGrupo $profesorGrupo): bool
    {
        return $authUser->can('View:ProfesorGrupo');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProfesorGrupo');
    }

    public function update(AuthUser $authUser, ProfesorGrupo $profesorGrupo): bool
    {
        return $authUser->can('Update:ProfesorGrupo');
    }

    public function delete(AuthUser $authUser, ProfesorGrupo $profesorGrupo): bool
    {
        return $authUser->can('Delete:ProfesorGrupo');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ProfesorGrupo');
    }

    public function restore(AuthUser $authUser, ProfesorGrupo $profesorGrupo): bool
    {
        return $authUser->can('Restore:ProfesorGrupo');
    }

    public function forceDelete(AuthUser $authUser, ProfesorGrupo $profesorGrupo): bool
    {
        return $authUser->can('ForceDelete:ProfesorGrupo');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProfesorGrupo');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProfesorGrupo');
    }

    public function replicate(AuthUser $authUser, ProfesorGrupo $profesorGrupo): bool
    {
        return $authUser->can('Replicate:ProfesorGrupo');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProfesorGrupo');
    }

}