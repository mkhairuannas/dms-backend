<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Pest\Mutate\Mutators\Logical\TrueToFalse;

class DocumentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view documents');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Document $document): bool
    {
        // Check if the user is the admin
        if($user->hasRole('admin')){
            return true;
        }

        // Check if they don't even have the basic permission, block them
        if (!$user->can('view documents')) {
            return false;
        }

        // Department check
        if ($document->access_level !== 'Public' && $user->department_id !== $document->department_id){
            return false;
        }

        // Access level check
        if ($document->access_level === 'Confidential'){
            return $user->hasRole('manager');
        }

        return true;
    }

    public function download(User $user, Document $document){
        return $user->can('download documents') && $this->view($user, $document);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
        //return $user->hasRole('admin') || $user->can('upload documents');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Document $document): bool
    {
        if ($user->hasRole('admin')) return true;

        return $user->can('edit documents') && $user->department_id === $document->department_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Document $document): bool
    {
        return $user->hasRole('admin') || $user->id === $document->uploaded_by ;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Document $document): bool
    {
        return $user->hasRole('admin') || $user->hasRole('manager');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Document $document): bool
    {
        return $user->hasRole('admin');
    }
}
