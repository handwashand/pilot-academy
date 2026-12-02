<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Accounts are admin work, like the rest of AdminOnlyPolicy — except that a
 * superadmin's account is out of an ordinary admin's reach. Only a superadmin
 * may open, change or delete another superadmin (UserResource also leaves
 * them out of an admin's list).
 */
class UserPolicy extends AdminOnlyPolicy
{
    public function view(User $user, ?Model $record = null): bool
    {
        return parent::view($user, $record) && $this->reaches($user, $record);
    }

    public function update(User $user, ?Model $record = null): bool
    {
        return parent::update($user, $record) && $this->reaches($user, $record);
    }

    public function delete(User $user, ?Model $record = null): bool
    {
        return parent::delete($user, $record) && $this->reaches($user, $record);
    }

    private function reaches(User $user, ?Model $record): bool
    {
        return ! ($record instanceof User && $record->isSuperadmin()) || $user->isSuperadmin();
    }
}
