<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:12', 'confirmed', function ($field, $password, $fail) {
                if (strlen($password) > 72) {
                    $fail('新しいパスワードは72バイト以内で入力してください。');
                }
            }],
            'current_password' => ['required', 'string', 'current_password:web'],
        ]);

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $user->is_admin = true;
        $user->save();

        return redirect()->route('admin.index')->with('notice', 'スタッフを登録しました。');
    }
}
