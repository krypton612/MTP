<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Anio;
use Illuminate\Auth\Access\HandlesAuthorization;

class AnioPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Anio');
    }

    public function view(AuthUser $authUser, Anio $anio): bool
    {
        return $authUser->can('View:Anio');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Anio');
    }

    public function update(AuthUser $authUser, Anio $anio): bool
    {
        return $authUser->can('Update:Anio');
    }

    public function delete(AuthUser $authUser, Anio $anio): bool
    {
        return $authUser->can('Delete:Anio');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Anio');
    }

    public function restore(AuthUser $authUser, Anio $anio): bool
    {
        return $authUser->can('Restore:Anio');
    }

    public function forceDelete(AuthUser $authUser, Anio $anio): bool
    {
        return $authUser->can('ForceDelete:Anio');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Anio');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Anio');
    }

    public function replicate(AuthUser $authUser, Anio $anio): bool
    {
        return $authUser->can('Replicate:Anio');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Anio');
    }

}