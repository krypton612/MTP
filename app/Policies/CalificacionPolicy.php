<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Calificacion;
use Illuminate\Auth\Access\HandlesAuthorization;

class CalificacionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Calificacion');
    }

    public function view(AuthUser $authUser, Calificacion $calificacion): bool
    {
        return $authUser->can('View:Calificacion');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Calificacion');
    }

    public function update(AuthUser $authUser, Calificacion $calificacion): bool
    {
        return $authUser->can('Update:Calificacion');
    }

    public function delete(AuthUser $authUser, Calificacion $calificacion): bool
    {
        return $authUser->can('Delete:Calificacion');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Calificacion');
    }

    public function restore(AuthUser $authUser, Calificacion $calificacion): bool
    {
        return $authUser->can('Restore:Calificacion');
    }

    public function forceDelete(AuthUser $authUser, Calificacion $calificacion): bool
    {
        return $authUser->can('ForceDelete:Calificacion');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Calificacion');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Calificacion');
    }

    public function replicate(AuthUser $authUser, Calificacion $calificacion): bool
    {
        return $authUser->can('Replicate:Calificacion');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Calificacion');
    }

}