<?php

namespace App\Policies;
use App\Models\Subscription;
use App\Models\User;
class SubscriptionPolicy
{
    public function viewAdmin(User $user): bool
    {
        return $user->can('viewSubscriptionsAdmin');
    }
    public function create(User $user): bool
    {
        return $user->can('createSubscription');
    }
    public function update(User $user, Subscription $subscription): bool
    {
        if ($user->can('editSubscription')) {
            return true;
        }
        return $user->can('editOwnSubscription')
            && $subscription->user_id === $user->id;
    }
    public function delete(User $user, Subscription $subscription): bool
    {
        return $user->can('deleteSubscription');
    }
}
