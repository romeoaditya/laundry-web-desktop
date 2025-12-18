<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Paket;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaketPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Paket');
    }

    public function view(AuthUser $authUser, Paket $paket): bool
    {
        return $authUser->can('View:Paket');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Paket');
    }

    public function update(AuthUser $authUser, Paket $paket): bool
    {
        return $authUser->can('Update:Paket');
    }

    public function delete(AuthUser $authUser, Paket $paket): bool
    {
        return $authUser->can('Delete:Paket');
    }

    public function restore(AuthUser $authUser, Paket $paket): bool
    {
        return $authUser->can('Restore:Paket');
    }

    public function forceDelete(AuthUser $authUser, Paket $paket): bool
    {
        return $authUser->can('ForceDelete:Paket');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Paket');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Paket');
    }

    public function replicate(AuthUser $authUser, Paket $paket): bool
    {
        return $authUser->can('Replicate:Paket');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Paket');
    }

}