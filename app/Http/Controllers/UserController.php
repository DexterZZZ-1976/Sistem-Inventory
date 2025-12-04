<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $currentUser = auth()->user();
        
        // Super admin sees everyone, admins see only warehouse users
        if ($currentUser->role === 'super_admin') {
            $users = User::where('id', '!=', $currentUser->id)->paginate(10);
        } else {
            $users = User::where('role', 'warehouse')->paginate(10);
        }
        
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('super-admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,warehouse',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('super-admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:super_admin,admin,warehouse',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        if ($validated['password'] ?? null) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $currentUser = auth()->user();

        // Prevent any user from deleting themselves
        if ($user->id === $currentUser->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri');
        }

        // Super admin can delete anyone except themselves
        if ($currentUser->role === 'super_admin') {
            $userName = $user->name;
            $user->delete();
            return back()->with('success', "Pengguna '{$userName}' telah berhasil dihapus");
        }

        // Admin can only delete warehouse users
        if ($currentUser->role === 'admin') {
            if ($user->role !== 'warehouse') {
                return back()->with('error', 'Hanya pengguna warehouse yang dapat dihapus oleh admin');
            }
            $userName = $user->name;
            $user->delete();
            return back()->with('success', "Pengguna '{$userName}' telah berhasil dihapus");
        }

        return back()->with('error', 'Anda tidak memiliki izin untuk menghapus pengguna');
    }

    public function activityLogs()
    {
        // Get all stock movements as activity log
        $activities = \DB::table('stock_ins')
            ->select('stock_ins.id', 'stock_ins.reference', 'products.name as product_name', 'stock_ins.quantity', 'users.name as user_name', 'stock_ins.created_at', \DB::raw("'Stok Masuk' as activity_type"))
            ->join('products', 'stock_ins.product_id', '=', 'products.id')
            ->join('users', 'stock_ins.user_id', '=', 'users.id')
            ->union(
                \DB::table('stock_outs')
                    ->select('stock_outs.id', 'stock_outs.reason as reference', 'products.name as product_name', 'stock_outs.quantity', 'users.name as user_name', 'stock_outs.created_at', \DB::raw("'Stok Keluar' as activity_type"))
                    ->join('products', 'stock_outs.product_id', '=', 'products.id')
                    ->join('users', 'stock_outs.user_id', '=', 'users.id')
            )
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Convert string dates to Carbon instances
        foreach ($activities as $activity) {
            $activity->created_at = \Carbon\Carbon::parse($activity->created_at);
        }

        return view('super-admin.activity-logs', compact('activities'));
    }

    public function settings()
    {
        $totalUsers = User::count();
        $activeUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        $superAdminUsers = User::where('role', 'super_admin')->count();
        $warehouseUsers = User::where('role', 'warehouse')->count();

        return view('super-admin.settings', compact([
            'totalUsers',
            'activeUsers',
            'adminUsers',
            'superAdminUsers',
            'warehouseUsers'
        ]));
    }

    public function updateSettings(Request $request)
    {
        // Placeholder for future settings implementation
        return redirect()->route('super_admin.settings')->with('success', 'Pengaturan berhasil diperbarui');
    }
}
