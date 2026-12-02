<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user(); $orders = $user->orders()->orderByDesc('created_at')->limit(20)->get();
        return view('profile.show', compact('user','orders'));
    }
    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'login' => ['required','string','max:60','unique:users,login,'.$user->id],
            'email' => ['nullable','email','max:120','unique:users,email,'.$user->id],
            'phone' => ['nullable','string','max:30','unique:users,phone,'.$user->id],
            'last_name' => ['required','string','max:80'], 'first_name' => ['required','string','max:80'], 'middle_name' => ['nullable','string','max:80'],
        ]);
        $user->update($data);
        return back()->with('ok','Данные сохранены');
    }
    public function password(Request $request)
    {
        $data = $request->validate(['current_password' => ['required','current_password'], 'password' => ['required','string','min:6','confirmed']]);
        Auth::user()->update(['password' => Hash::make($data['password'])]);
        return back()->with('ok','Пароль изменён');
    }
}