<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\SubscriptionPackageUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();
        $carts = Cart::where('user_id', Auth::user()->id)->with('book')->get();

        $activePackageIds = SubscriptionPackageUser::where('user_id', $userId)
            ->whereDate('expired_date', '>', today())
            ->pluck('subscription_package_id');

        $packageUserNotBought = $carts
            ->whereNotNull('subscription_package_id')
            ->pluck('subscription_package_id')
            ->unique()
            ->diff($activePackageIds)
            ->values();

        $carts->each(function ($cart) use ($packageUserNotBought) {
            $cart->display_price = $cart->subscriptionPackage ? $cart->subscriptionPackage->price :
                $cart->book->price;

            $cart->needs_package = $packageUserNotBought->contains($cart->subscription_package_id);
        });

        $totalPrice = $carts->sum('display_price');

        return view('user.books.cart', compact('carts', 'totalPrice'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ngecek data apa aja yg dikirim blade ke controller
        // dd($request->all());

        if (! $request->purchase_option) {
            return redirect()->back()->with('error', 'Pastikan untuk memilih 
            jenis harga pembayaran');
        }

        // kurung [] yg pertama : menjadi acuan kapan di updatenya
        // kurung [] yg kedua : apa yang ingin di updatenya

        if ($request->action == 'add_to_cart') {
            Cart::updateOrCreate([
                'user_id' => Auth::user()->id,
                'book_id' => $request->book_id,
            ], [
                // jika purchase_option "none" (harga satuan) relasi ke paket langganan dikosongkan
                'subscription_package_id' => $request->purchase_option == 'none' ? null : $request->purchase_option,
            ]);

            return redirect()->route('cart')->with('success', 'Buku berhasil ditambahkan ke keranjang Anda!');
        }

        // Beli Sekarang : masukkan buku ke keranjang lalu langsung proses checkout
        $cart = Cart::updateOrCreate([
            'user_id' => Auth::user()->id,
            'book_id' => $request->book_id,
        ], [
            'subscription_package_id' => $request->purchase_option == 'none' ? null : $request->purchase_option,
        ]);

        // gunakan fungsi checkout yang sudah ada agar langsung diarahkan ke halaman pembayaran Midtrans
        $request->merge(['selected_carts' => [$cart->id]]);

        return app(CheckoutController::class)->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart, $id)
    {
        Cart::where('id', $id)->where('user_id', Auth::id())->delete();

        return redirect()->route('cart')->with('success', 'Buku Berhasil Di Hapus Dari Keranjang');
    }
}
