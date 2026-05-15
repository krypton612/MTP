<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Certificacion;
use Illuminate\Auth\Access\HandlesAuthorization;

class CertificacionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Certificacion');
    }

    public function view(AuthUser $authUser, Certificacion $certificacion): bool
    {
        return $authUser->can('View:Certificacion');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Certificacion');
    }

    public function update(AuthUser $authUser, Certificacion $certificacion): bool
    {
        return $authUser->can('Update:Certificacion');
    }

    public function delete(AuthUser $authUser, Certificacion $certificacion): bool
    {
        return $authUser->can('Delete:Certificacion');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Certificacion');
    }

    public function restore(AuthUser $authUser, Certificacion $certificacion): bool
    {
        return $authUser->can('Restore:Certificacion');
    }

    public function forceDelete(AuthUser $authUser, Certificacion $certificacion): bool
    {
        return $authUser->can('ForceDelete:Certificacion');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Certificacion');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Certificacion');
    }

    public function replicate(AuthUser $authUser, Certificacion $certificacion): bool
    {
        return $authUser->can('Replicate:Certificacion');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Certificacion');
    }

}