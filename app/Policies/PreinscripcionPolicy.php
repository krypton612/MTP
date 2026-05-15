<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Preinscripcion;
use Illuminate\Auth\Access\HandlesAuthorization;

class PreinscripcionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Preinscripcion');
    }

    public function view(AuthUser $authUser, Preinscripcion $preinscripcion): bool
    {
        return $authUser->can('View:Preinscripcion');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Preinscripcion');
    }

    public function update(AuthUser $authUser, Preinscripcion $preinscripcion): bool
    {
        return $authUser->can('Update:Preinscripcion');
    }

    public function delete(AuthUser $authUser, Preinscripcion $preinscripcion): bool
    {
        return $authUser->can('Delete:Preinscripcion');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Preinscripcion');
    }

    public function restore(AuthUser $authUser, Preinscripcion $preinscripcion): bool
    {
        return $authUser->can('Restore:Preinscripcion');
    }

    public function forceDelete(AuthUser $authUser, Preinscripcion $preinscripcion): bool
    {
        return $authUser->can('ForceDelete:Preinscripcion');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Preinscripcion');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Preinscripcion');
    }

    public function replicate(AuthUser $authUser, Preinscripcion $preinscripcion): bool
    {
        return $authUser->can('Replicate:Preinscripcion');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Preinscripcion');
    }

}