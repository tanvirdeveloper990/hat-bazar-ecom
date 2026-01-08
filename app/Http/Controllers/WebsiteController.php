<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\AboutUS;
use App\Models\Affiliate;
use App\Models\Bannar;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\CommissionLevel;
use App\Models\CommonSection;
use App\Models\Coupon;
use App\Models\CustomerContact;
use App\Models\CustomerReview;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerCommission;
use App\Models\Setting;
use App\Models\SslCommerc;
use App\Models\Team;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Contracts\Service\Attribute\Required;

class WebsiteController extends Controller
{


    public function index()
    {
        $setting = Setting::first();
        $categories = Category::with('products')->where('status', 1)->get();
        $banners = Bannar::where('status', 1)->get();
        return view('frontend.index', compact('setting', 'categories', 'banners'));
    }

    public function about()
    {
        $data = AboutUS::first();
        $teams = Team::where('status', 1)->get();
        $clients = Client::where('status', 1)->get();
        return view('frontend.about', compact('data', 'teams', 'clients'));
    }
    public function sellers()
    {
        $sellers = Vendor::where('status', 1)->latest()->get();
        return view('frontend.sellers', compact('sellers'));
    }
    public function shop($slug)
    {
        $sellers = Vendor::where('shop_slug', $slug)->first();
        return view('frontend.sellers-shop', compact('sellers'));
    }

    public function affiliateRegister()
    {
        return view('affiliate.register');
    }
    public function affiliateLogin()
    {
        return view('affiliate.login');
    }


    // Store affiliate registration
    public function storeaffiliate(Request $request)
    {
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:affiliates,email',
            'phone' => 'required|string|unique:affiliates,phone',
            'username' => 'required|string|unique:affiliates,username',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $affiliate = Affiliate::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'email' => $request->email,
            'phone' => $request->phone,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'website_url' => $request->website_url,
            'social_media_link' => $request->social_media_link,
            'promotion_method' => $request->promotion_method,
            'referal_name_id' => $request->referal_name_id,
            'status' => 'pending', // default
        ]);

        return redirect()->back()->with('success', 'Registration successful! Your account is pending approval.');
    }


    public function sellerRegister()
    {
        return view('frontend.seller-register');
    }
    public function sellerLogin()
    {
        return view('frontend.seller-login');
    }


    // Store seller registration
    public function storeSeller(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'shop_name'   => 'required|string|max:255|unique:vendors,shop_name',
            'email'       => 'required|email|unique:vendors,email',
            'phone'       => 'required|string|max:20|unique:vendors,phone',
            'password'    => 'required|min:6|confirmed',
            'address'     => 'nullable|string',
            'city'        => 'nullable|string|max:100',
            'country'     => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:500',

            'logo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner'      => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        // Generate shop slug
        $shop_slug = Str::slug($request->shop_name);

        // Ensure slug is unique
        $originalSlug = $shop_slug;
        $counter = 1;
        while (Vendor::where('shop_slug', $shop_slug)->exists()) {
            $shop_slug = $originalSlug . '-' . $counter++;
        }

        // Upload images using ImageHelper
        $logo = $request->hasFile('logo')
            ? ImageHelper::uploadImage($request->file('logo'))
            : null;

        $banner = $request->hasFile('banner')
            ? ImageHelper::uploadImage($request->file('banner'))
            : null;

        // Save seller
        Vendor::create([
            'name'        => $request->name,
            'shop_name'   => $request->shop_name,
            'shop_slug'   => $shop_slug,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'password'    => Hash::make($request->password),
            'address'     => $request->address,
            'city'        => $request->city,
            'country'     => $request->country,
            'postal_code' => $request->postal_code,
            'description' => $request->description,
            'logo'        => $logo,
            'banner'      => $banner,
            'status'      => 'inactive',
        ]);

        return back()->with('success', 'Seller Registration Successful! & Waiting for Approval');
    }



    public function products(Request $request)
    {
        $setting = Setting::first();

        $query = Product::where('status', 1);

        $categoryName = 'All Products'; // default title

        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
            $category = Category::find($request->category);
            if ($category) {
                $categoryName = $category->name; // set category name dynamically
            }
        }

        $products = $query->latest()->get();

        return view('frontend.products', compact('setting', 'products', 'categoryName'));
    }



    public function singleBlog($slug)
    {
        $data = Blog::where('slug', $slug)->firstOrFail(); // not found হলে automatic 404
        $setting = Setting::first();
        $products = Product::where('status', 1)->latest()->get();
        return view('frontend.blog-single', compact('data', 'setting', 'products'));
    }

    public function productSingle($slug)
    {
        $item = Product::where('slug', $slug)->firstOrFail(); // not found হলে automatic 404
        $setting = Setting::first();

        $affiliate = '';
        $referal = '';
        // Related products fetch
        $relatedProducts = $item->relatedProducts();
        return view('frontend.product-single', compact('item', 'setting', 'relatedProducts', 'affiliate', 'referal'));
    }


    public function productSingleAffiliateReferal($slug, $referal_code)
    {
        // Get product
        $item = Product::where('slug', $slug)->firstOrFail();

        // Get settings (if needed)
        $setting = Setting::first();

        // Get affiliate by referal_code
        $referal = Affiliate::where('referal_code', $referal_code)->firstOrFail();

        // Get related products (if applicable)
        $relatedProducts = $item->relatedProducts();

        $affiliate = ''; // optional if needed

        return view('frontend.product-single', compact('item', 'setting', 'relatedProducts', 'affiliate', 'referal'));
    }
    public function productSingleAffiliateReferalUser($slug, $referal_code)
    {
        // Get product
        $item = Product::where('slug', $slug)->firstOrFail();

        // Get settings (if needed)
        $setting = Setting::first();

        // Get affiliate by referal_code
        $referal = User::where('referal_code', $referal_code)->firstOrFail();

        // Get related products (if applicable)
        $relatedProducts = $item->relatedProducts();

        $affiliate = ''; // optional if needed

        return view('frontend.product-single', compact('item', 'setting', 'relatedProducts', 'affiliate', 'referal'));
    }


    public function productSingleAffiliate($slug, $affiliate_id)
    {
        $item = Product::where('slug', $slug)->firstOrFail(); // If not found, it will automatically throw a 404
        $setting = Setting::first();

        // Retrieve the affiliate details
        $affiliate = Affiliate::findOrFail($affiliate_id);

        // Fetch related products
        $relatedProducts = $item->relatedProducts();

        $referal = '';

        // Return the view with the necessary data
        return view('frontend.product-single', compact('item', 'setting', 'relatedProducts', 'affiliate', 'referal'));
    }





    public function categories($slug)
    {
        $category = Category::with('products')->where('slug', $slug)->firstOrFail(); // not found হলে automatic 404
        $setting = Setting::first();
        return view('frontend.categories', compact('category', 'setting'));
    }

    public function liveSearch(Request $request)
    {
        $query = $request->get('q');

        $products = Product::select('id', 'name', 'slug', 'regular_price', 'sale_price')
            ->where('name', 'like', "%{$query}%")
            ->limit(8)
            ->get();

        return response()->json($products);
    }

    // public function validateCoupon(Request $request)
    // {
    //     $coupon = Coupon::where('coupon_code', $request->coupon_code)
    //         ->where('status', 1)
    //         ->first();

    //     if ($coupon) {
    //         return response()->json([
    //             'valid' => true,
    //             'amount' => $coupon->amount
    //         ]);
    //     } else {
    //         return response()->json(['valid' => false]);
    //     }
    // }
    
    

    public function validateCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string'
        ]);
    
        $coupon = Coupon::where('coupon_code', $request->coupon_code)
            ->where('status', 1)
            ->first();
    
        // ❌ Coupon not found
        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid coupon code'
            ]);
        }
    
        // ✅ Coupon has point requirement
        if ($coupon->point > 0) {
    
            // 🔐 Auth check required
            if (!Auth::check()) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Please login to use this coupon'
                ]);
            }
    
            $user = Auth::user();
    
            // ❌ Not enough points
            if ($user->total_point < $coupon->point) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Not enough points to use this coupon'
                ]);
            }
        }
    
        // ✅ Coupon valid
        return response()->json([
            'valid'  => true,
            'amount' => $coupon->amount,
            'coupon' => $coupon->coupon_code,
            'point' => $coupon->point,
        ]);
    }




    public function checkout()
    {
        $ssl = SslCommerc::first();
        $item = Setting::first();
        return view('frontend.checkout', compact('ssl', 'item'));
    }
    
    
    public function orderStore(Request $request)
{
    $request->validate([
        'customer_name'  => 'required|string',
        'phone'          => 'required|string',
        'address'        => 'required|string',
        'delivery_area'  => 'required|string',
        'payment_method' => 'required|string',
        'items'          => 'required|array',
        'total'          => 'required|numeric',
        'coupon_code'    => 'nullable|string',
        'coupon_amount'  => 'nullable|numeric|min:0',
        'coupon_point'   => 'nullable|numeric|min:0',
    ]);

    $user = Auth::user();
    $couponPoint = (int) ($request->coupon_point ?? 0);
    
    // dd($couponPoint);

    // Guest user handling
    if (!$user) {
        $uniqueString = Str::random(6) . time();
        $guestEmail = 'guest_' . $uniqueString . '@example.com';
        $guestUsername = 'guest_' . $uniqueString;

        $user = User::create([
            'name'        => $request->customer_name,
            'phone'       => $request->phone,
            'address'     => $request->address,
            'email'       => $guestEmail,
            'username'    => $guestUsername,
            'password'    => bcrypt(Str::random(8)),
            'total_point' => 0,
        ]);
    } else {
        // Logged-in user update
        $user->update([
            'address' => $request->address,
        ]);
    }

    $userId = $user->id;

    // ✅ Coupon point minus (only for logged-in users)
    if ($couponPoint > 0 && $user->total_point >= $couponPoint) {
        // Force update using save() instead of decrement() for reliability
        $user->total_point = $user->total_point - $couponPoint;
        $user->save();
    }

    // Create Order
    $order = Order::create([
        'user_id'         => $userId,
        'total'           => $request->total,
        'status'          => 'pending',
        'payment_method'  => $request->payment_method,
        'delivery_area'   => $request->delivery_area,
        'delivery_charge' => $request->delivery_charge ?? 0,
        'transaction_id'  => $request->transaction_id ?? null,
        'payment_date'    => now(),
        'payment_status'  => 'pending',
        'coupon_code'     => $request->coupon_code ?? null,
        'coupon'          => $request->coupon_amount ?? 0,
    ]);

    // Calculate product points
    $earnedPoints = 0;
    foreach ($request->items as $item) {
        $product = Product::find($item['id']);

        if ($product) {
            $earnedPoints += ($product->point ?? 0) * $item['quantity'];
        }

        OrderItem::create([
            'order_id'           => $order->id,
            'product_id'         => $item['id'],
            'product_variant_id' => $item['variant_id'] ?? null,
            'quantity'           => $item['quantity'],
            'price'              => $item['price'],
        ]);
    }

    // Add earned points to user
    if ($earnedPoints > 0) {
        $user->total_point += $earnedPoints;
        $user->save();
    }

    session()->flash('success', 'Order Created Successfully');

    return response()->json([
        'success' => true,
        'id'      => $order->order_id,
    ]);
}


    // public function orderStore(Request $request)
    // {
    //     $request->validate([
    //         'customer_name' => 'required|string',
    //         'phone' => 'required|string',
    //         'address' => 'required|string',
    //         'delivery_area' => 'required|string',
    //         'payment_method' => 'required|string',
    //         'items' => 'required|array',
    //         'total' => 'required|numeric',
    //         'coupon_point' => 'nullable|numeric|min:0',
    //     ]);

    //     // User ID check
    //   $user = Auth::user();

    //     if (!$user) {
    //         // Guest user
    //         $uniqueString = Str::random(6) . time();
    //         $guestEmail = 'guest_' . $uniqueString . '@example.com';
    //         $guestUsername = 'guest_' . $uniqueString;

    //         $user = User::create([
    //             'name' => $request->customer_name,
    //             'phone' => $request->phone,
    //             'address' => $request->address,
    //             'email' => $guestEmail,
    //             'username' => $guestUsername,
    //             'password' => bcrypt(Str::random(8)),
    //             'total_point' => 0,
    //         ]);
    //     } else {
    //         // Logged-in user, update address (and optionally phone/name)
    //         $user->update([
    //             'address' => $request->address,
    //             // 'phone' => $request->phone,
    //             // 'name' => $request->customer_name,
    //         ]);
    //     }

    //     $userId = $user->id;


    //     // Create Order
    //     $order = Order::create([
    //         'user_id' => $userId,
    //         'total' => $request->total,
    //         'status' => 'pending',
    //         'payment_method' => $request->payment_method,
    //         'delivery_area' => $request->delivery_area,
    //         'delivery_charge' => $request->delivery_charge ?? 0,
    //         'transaction_id' => $request->transaction_id ?? null,
    //         'payment_date' => now(),
    //         'payment_status' => 'pending',
    //         'coupon_code' => $request->coupon_code ?? null,
    //         'coupon' => $request->coupon_amount ?? 0,
    //     ]);
        
    //     // 👉 Total earned points
    //     $earnedPoints = 0;

    //     // Save order items
    //     foreach ($request->items as $item) {
            
    //         $product = Product::find($item['id']);

    //         if ($product) {
    //             $earnedPoints += ($product->point ?? 0) * $item['quantity'];
    //         }
    
    //         OrderItem::create([
    //             'order_id' => $order->id,
    //             'product_id' => $item['id'], // ✅ id ব্যবহার করো JS অনুযায়ী
    //             'product_variant_id' => $item['variant_id'] ?? null, // ✅ key match
    //             'quantity' => $item['quantity'],
    //             'price' => $item['price'],
    //         ]);
    //     }
        
    //     // ✅ User total_point update (পুরানোটার সাথে add)
    //     $user->increment('total_point', $earnedPoints);

    //     session()->flash('success', 'Order Created Successfully');

    //     return response()->json([
    //         'success' => true,
    //         'id' => $order->order_id,
    //     ]);
    // }




    public function reviews()
    {
        $setting = Setting::first();
        return view('frontend.reviews', compact('setting'));
    }
    public function contacts()
    {
        $setting = Setting::first();
        return view('frontend.contacts', compact('setting'));
    }

    public function contactStore(Request $request)
    {
        $data = $request->all();
        CustomerContact::create($data);
        return redirect()->back()->with('success', 'Thank you for contacting us!');
    }



    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        $socialUser = Socialite::driver($provider)->user();

        $imagePath = null;

        if ($socialUser->getAvatar()) {
            // Download image from URL
            $imageContents = file_get_contents($socialUser->getAvatar());

            // Generate unique filename
            $filename = 'users/' . Str::uuid() . '.jpg';

            // Store image to storage/app/public/users
            Storage::disk('public')->put($filename, $imageContents);

            $imagePath = $filename;
        }

        $user = User::firstOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'email' => $socialUser->getEmail(),
                'password' => bcrypt(Str::random(24)),
                'image' => $imagePath,
            ]
        );

        // Optional: Update image if user already exists but has no image
        if (!$user->image && $imagePath) {
            $user->image = $imagePath;
            $user->save();
        }

        Auth::login($user);
        return redirect()->intended('/home');
    }


    public function showRegistrationForm($referrer_id = null)
    {
        return view('auth.register-refer', ['referrer_id' => $referrer_id]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required|digits_between:10,14|unique:users',
            'password' => 'required|confirmed|min:6',
            'referrer_id' => 'nullable|exists:users,id',
        ]);


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'referrer_id' => $request->referrer_id,
        ]);

        // Log in the user
        auth()->login($user);

        // Trigger email verification event
        event(new Registered($user));

        return redirect()->route('verification.notice');
    }

    // Track Order
    // public function trackorder()
    // {
    //     return view('frontend.track-order');
    // }

    public function trackorder(Request $request)
    {
        $order = null;

        if ($request->has('invoice_id')) {
            $invoiceId = $request->invoice_id;

            $order = Order::with('orderItems.product', 'user')
                ->where('order_id', $invoiceId)
                ->first();
        }

        return view('frontend.track-order', compact('order'));
    }

    public function orderSuccess($order_id)
    {
        $data = Order::where('order_id', $order_id)->firstOrFail();
        $setting = Setting::first();
        return view('frontend.success', compact('data','setting'));
    }
}
