<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function sendNewLoginInfo(User $id)
    {
        Mail::to($request->user())->send(new MailableClass);
    }
}
