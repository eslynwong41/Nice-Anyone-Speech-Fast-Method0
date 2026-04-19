<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\GetAnnouncemtntRequest;
use App\Models\User;
use App\Http\Requests\UpdateUserRequest;
use App\Models\AnnouncementLog;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // GET /users
    public function index()
    {
        return User::latest()->paginate(10);
    }

    // POST /users
    public function store(CreateUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        return response()->json([
            'message' => 'User created',
            'data' => $user
        ]);
    }

    // GET /users/{id}
    public function show(User $user)
    {
        return $user;
    }

    // PUT /users/{id}
    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());

        return response()->json([
            'message' => 'User updated',
            'data' => $user
        ]);
    }

    public function announcements(GetAnnouncemtntRequest $request)
    {
        $list = AnnouncementLog::with('announcement')
            ->where('user_id', 1)
            ->where('status', 0)
            ->get()
            ->pluck('announcement.description');

        return view('index', compact('logs'));
    }
}
