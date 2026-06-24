<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('profile');
        return view('customer.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name'           => ['nullable','string','max:120'],
            'email'          => ['nullable','email','unique:users,email,'.$user->id],
            'first_name'     => ['nullable','string','max:80'],
            'last_name'      => ['nullable','string','max:80'],
            'dob'            => ['nullable','date'],
            'address'        => ['nullable','string','max:255'],
            'monthly_income' => ['nullable','numeric','min:0'],
        ]);

        $user->update(collect($data)->only(['name','email'])->toArray());
        $user->profile()->updateOrCreate(['user_id' => $user->id], collect($data)->except(['name','email'])->toArray());

        return back()->with('success', 'Profile updated.');
    }

    public function uploadDoc(Request $request)
    {
        $request->validate([
            'doc_type' => ['required','string'],
            'file'     => ['required','file','max:4096'],
        ]);
        $path = $request->file('file')->store('docs/'.Auth::id(), 'public');
        $field = $request->doc_type.'_path';
        Auth::user()->profile()->update([$field => $path]);
        return back()->with('success', 'Document uploaded.');
    }
}
