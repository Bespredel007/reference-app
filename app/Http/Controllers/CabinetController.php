<?php

namespace App\Http\Controllers;

use App\Models\Specialist;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CabinetController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'subscriptionsCount' => Subscription::count(),
                'specialistsCount' => Specialist::count(),
                'trainingsCount' => 0,
                'usersCount' => User::count(),
            ]);
        }

        if ($user->hasRole('trainer')) {
            return view('cabinet.trainer', [
                'ownSubscriptions' => Subscription::where('user_id', $user->id)->get(),
                'trainingsCount' => 0,
            ]);
        }

        return view('cabinet.client', [
            'user' => $user,
            'subscription' => $user->subscription,
            'subscriptions' => Subscription::orderBy('title')->get(),
            'subscriptionsCount' => Subscription::count(),
        ]);
    }


}
