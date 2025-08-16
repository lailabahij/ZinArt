<?php

namespace App\Policies;

use App\Models\Annance;
use App\Models\User;

class AnnancePolicy
{
    // Tout utilisateur connecté peut voir la liste
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Tout utilisateur connecté peut voir une annonce
    public function view(User $user, Annance $annance): bool
    {
        return true;
    }

    // Tout utilisateur connecté peut créer une annonce
    public function create(User $user): bool
    {
        return true;
    }

    // Modifier si c'est le propriétaire
    public function update(User $user, Annance $annance): bool
    {
        return $user->id === $annance->user_id;
    }

    // Supprimer si c'est le propriétaire
    public function delete(User $user, Annance $annance): bool
    {
        return $user->id === $annance->user_id;
    }

    public function restore(User $user, Annance $annance): bool
    {
        return false; // optionnel, à adapter
    }

    public function forceDelete(User $user, Annance $annance): bool
    {
        return false; // optionnel, à adapter
    }
}
