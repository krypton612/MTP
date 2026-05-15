<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\InscripcionProduccion;
use Illuminate\Auth\Access\HandlesAuthorization;

class InscripcionProduccionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:InscripcionProduccion');
    }

    public function view(AuthUser $authUser, InscripcionProduccion $inscripcionProduccion): bool
    {
        return $authUser->can('View:InscripcionProduccion');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:InscripcionProduccion');
    }

    public function update(AuthUser $authUser, InscripcionProduccion $inscripcionProduccion): bool
    {
        return $authUser->can('Update:InscripcionProduccion');
    }

    public function delete(AuthUser $authUser, InscripcionProduccion $inscripcionProduccion): bool
    {
        return $authUser->can('Delete:InscripcionProduccion');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:InscripcionProduccion');
    }

    public function restore(AuthUser $authUser, InscripcionProduccion $inscripcionProduccion): bool
    {
        return $authUser->can('Restore:InscripcionProduccion');
    }

    public function forceDelete(AuthUser $authUser, InscripcionProduccion $inscripcionProduccion): bool
    {
        return $authUser->can('ForceDelete:InscripcionProduccion');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:InscripcionProduccion');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:InscripcionProduccion');
    }

    public function replicate(AuthUser $authUser, InscripcionProduccion $inscripcionProduccion): bool
    {
        return $authUser->can('Replicate:InscripcionProduccion');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:InscripcionProduccion');
    }

}