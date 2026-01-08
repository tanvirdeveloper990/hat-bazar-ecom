<?php

namespace App\Http\Controllers;

use App\Models\CommissionEarn;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\OrderItem;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $userId = Auth::id();

        // Total Orders
        $orders = Order::where('user_id', $userId)->latest()->get();

        return view('user.dashboard', compact(
            'orders',
    
        ));
    }

    public function settings()
    {
        return view('settings');
    }
    public function profile()
    {
        $user = Auth::user();

        $totalOrders = $user->orders()->count(); // relation থাকতে হবে

        return view('user.profile', compact('user','totalOrders'));
    }


   

    public function passwordEdit()
    {

        return view('user.change-password');
    }


     public function profileEdit()
    {
        $data = Auth::user();
        return view('user.profile-edit', compact('data'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => ['nullable','unique:users,phone,' . $user->id],
            'dob' => 'nullable|date',
            'gender' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Image
        if ($request->hasFile('image')) {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            $file = $request->file('image');
            $path = 'users/' . Str::uuid() . '.' . $file->getClientOriginalExtension();

            Storage::disk('public')->put($path, file_get_contents($file));

            $validated['image'] = $path;
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }


    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'min:3', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'The current password is incorrect.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
            'new_password.different' => 'The new password must be different from the current password.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password has been updated successfully.');
    }

    public function details($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);

        return view('user.partials.order_modal', compact('order'));
    }
    
    
    public function coupons()
    {
         $user = Auth::user();

        // user total point
        $totalPoint = $user->total_point ?? 0;
    
        // eligible coupons
        $coupons = Coupon::where('status', 1)
            ->where('point', '<=', $totalPoint)
            ->orderBy('point', 'asc')
            ->get();
    
        return view('user.coupon', compact('coupons', 'totalPoint'));
        
    }

}
