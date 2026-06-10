<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view(
            'admin.users.index',
            compact('users')
        );
    }

    public function create()
    {
        return view(
            'admin.users.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|min:6'
        ]);

        $user = User::create([

            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make(
                $request->password
            )
        ]);

        // Trigger event registered
        event(new Registered($user));

        // Kirim email verifikasi secara langsung
        $user->sendEmailVerificationNotification();

        return redirect('/admin/users')
            ->with(
                'success',
                'User berhasil ditambahkan dan email verifikasi telah dikirim'
            );
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view(
            'admin.users.edit',
            compact('user')
        );
    }

    public function update(
        Request $request,
        $id
    ) {
        $user = User::findOrFail($id);

        $request->validate([

            'name' => 'required|string|max:255',

            'email' =>
                'required|email|unique:users,email,' .
                $user->id
        ]);

        $user->update([

            'name' => $request->name,

            'email' => $request->email
        ]);

        return redirect('/admin/users')
            ->with(
                'success',
                'User berhasil diperbarui'
            );
    }

    public function destroy($id)
    {
        User::findOrFail($id)
            ->delete();

        return redirect('/admin/users')
            ->with(
                'success',
                'User berhasil dihapus'
            );
    }
}