<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;

Broadcast::channel('admin-panel', function (User $user) {
    return $user->esAdmin();
});

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
