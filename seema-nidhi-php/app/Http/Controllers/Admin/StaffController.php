<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $staff = User::whereIn('role', ['admin','manager','officer','auditor','recovery'])
            ->latest()->paginate(20);
        return view('admin.staff.index', compact('staff'));
    }

    public function create() { return view('admin.staff.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:120'],
            'email'    => ['required','email','unique:users,email'],
            'mobile_number' => ['required','digits:10','unique:users,mobile_number'],
            'role'     => ['required','in:admin,manager,officer,auditor,recovery'],
            'password' => ['required','min:8'],
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['status']   = 'active';
        User::create($data);
        return redirect()->route('admin.staff.index')->with('success','Staff member created.');
    }

    public function destroy(User $user)
    {
        abort_if($user->role === 'admin' && User::where('role','admin')->count() === 1, 400, 'Cannot delete last admin.');
        $user->delete();
        return back()->with('success','Staff removed.');
    }
}
