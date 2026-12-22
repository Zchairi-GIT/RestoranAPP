<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Notification;
use App\Models\Review;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function home()
    {
        $menus = Menu::WhereIn('id',[5,7,8,12])->get();
        // Transform the DB columns to match what the Blade view expects
        $menus->map(function ($item) {
            $item->id_menu = $item->id;
            $item->nama_menu = $item->name;
            $item->foto = $item->image;
            $item->kategori_menu = $item->category;
            $item->harga = $item->price;
            $item->stok_tampil = $item->stock;
            return $item;
        });
        
        $reviews = \App\Models\Review::with('user')->latest()->take(3)->get();
        
        // Rata-rata Ulasan & Distribusi untuk Frontend
        $totalUlasan = \App\Models\Review::count();
        $ratingRataRata = \App\Models\Review::avg('rating') ?? 0;
        
        $ratingCounts = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingCounts[$i] = \App\Models\Review::where('rating', $i)->count();
        }
        
        $cartCount = session('cart') ? count(session('cart')) : 0;
        return view('customer.pelanggan.index', compact('menus', 'cartCount', 'reviews', 'totalUlasan', 'ratingRataRata', 'ratingCounts'));
    }

    public function menu()
    {
        $menus = Menu::orderBy('id', 'desc')->get();
        $menus->map(function ($item) {
            $item->id_menu = $item->id;
            $item->nama_menu = $item->name;
            $item->foto = $item->image;
            $item->kategori_menu = $item->category;
            $item->harga = $item->price;
            $item->stok_tampil = $item->stock;
            return $item;
        });

        $cartCount = session('cart') ? count(session('cart')) : 0;
        return view('customer.pelanggan.menu', compact('menus', 'cartCount'));
    }

    public function reviews()
    {
        $reviews = \App\Models\Review::with('user')->latest()->get();
        $cartCount = session('cart') ? count(session('cart')) : 0;
        return view('customer.pelanggan.reviews', compact('reviews', 'cartCount'));
    }

    public function addCart(Request $request)
    {
        $menu_id = $request->menu_id;
        $menu = Menu::findOrFail($menu_id);
        
        $cart = session()->get('cart', []);
        
        $currentQuantity = isset($cart[$menu_id]) ? $cart[$menu_id]['quantity'] : 0;
        
        if ($currentQuantity + 1 > $menu->stock) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, stok ' . $menu->name . ' tidak mencukupi (sisa: ' . $menu->stock . ')'
                ], 400);
            }
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }
        
        if (isset($cart[$menu_id])) {
            $cart[$menu_id]['quantity']++;
        } else {
            $cart[$menu_id] = [
                'name' => $menu->name,
                'quantity' => 1,
                'price' => $menu->price,
            ];
        }
        
        session()->put('cart', $cart);
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cartCount' => count($cart),
                'message' => 'Berhasil ditambahkan ke keranjang!',
                'cartDrawerHtml' => view('customer.pelanggan.partials.cart_drawer')->render(),
                'checkoutHtml' => view('customer.pelanggan.checkout')->render()
            ]);
        }

        return redirect()->back()->with('success', 'Menu ditambahkan ke keranjang!');
    }

    public function reduceCart(Request $request)
    {
        $menu_id = $request->menu_id;
        $cart = session()->get('cart');
        
        if (isset($cart[$menu_id])) {
            if ($cart[$menu_id]['quantity'] > 1) {
                $cart[$menu_id]['quantity']--;
            } else {
                unset($cart[$menu_id]);
            }
            session()->put('cart', $cart);
        }
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cartCount' => $cart ? count($cart) : 0,
                'cartDrawerHtml' => view('customer.pelanggan.partials.cart_drawer')->render(),
                'checkoutHtml' => view('customer.pelanggan.checkout')->render()
            ]);
        }

        return redirect()->back();
    }

    public function removeCart(Request $request)
    {
        $menu_id = $request->menu_id;
        $cart = session()->get('cart');
        
        if (isset($cart[$menu_id])) {
            unset($cart[$menu_id]);
            session()->put('cart', $cart);
        }
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cartCount' => $cart ? count($cart) : 0,
                'message' => 'Berhasil dihapus dari keranjang!',
                'cartDrawerHtml' => view('customer.pelanggan.partials.cart_drawer')->render(),
                'checkoutHtml' => view('customer.pelanggan.checkout')->render()
            ]);
        }

        return redirect()->back();
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'no_hp' => 'required|string',
            'pengiriman' => 'required|string',
        ]);

        $cart = session()->get('cart');
        if (!$cart) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        $result = DB::transaction(function () use ($request, $cart) {
            $verifiedItems = [];
            $total = 0;
            $itemsText = [];

            // Cek stok dan ambil harga terbaru dari DB dengan row-level lock
            foreach ($cart as $id => $details) {
                $menu = Menu::where('id', $id)->lockForUpdate()->first();
                if (! $menu || $menu->stock < $details['quantity']) {
                    $namaMenu = $menu ? $menu->name : $details['name'];
                    $sisa = $menu ? $menu->stock : 0;
                    return [
                        'error' => "Mohon maaf, stok untuk {$namaMenu} tidak mencukupi. Sisa stok: {$sisa}. Silakan kurangi pesanan Anda.",
                    ];
                }

                $verifiedItems[] = [
                    'menu' => $menu,
                    'quantity' => (int) $details['quantity'],
                    'price' => $menu->price,
                ];
                $total += $menu->price * (int) $details['quantity'];
                $itemsText[] = ((int) $details['quantity']) . 'x ' . $menu->name;
            }

            $ongkir = ($request->pengiriman === 'diantar') ? 10000 : 0;
            $total += $ongkir;

            // Gunakan kode sementara yang unik (UUID) agar tidak bentrok constraint unique
            $order = Order::create([
                'order_code' => 'TEMP-' . Str::uuid(),
                'items' => implode(', ', $itemsText),
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $request->pembayaran,
                'order_date' => now()->toDateString(),
                'user_id' => auth()->id(),
                'no_hp' => $request->no_hp,
                'pengiriman' => $request->pengiriman,
                'alamat' => $request->alamat,
                'bank_tujuan' => $request->bank_tujuan,
            ]);

            // Gunakan ID pesanan agar kode ORD-XXXX dijamin unik dan bebas race condition
            $order->update([
                'order_code' => 'ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT),
            ]);

            foreach ($verifiedItems as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu']->id,
                    'jumlah' => $item['quantity'],
                    'harga' => $item['price'],
                ]);

                $item['menu']->decrement('stock', $item['quantity']);
            }

            // Buat notifikasi untuk Admin
            Notification::create([
                'title' => 'Pesanan Baru Masuk!',
                'message' => 'Pesanan ' . $order->order_code . ' sebesar Rp ' . number_format($total, 0, ',', '.') . ' telah masuk.',
                'type' => 'order',
                'is_read' => false,
            ]);

            return ['order' => $order];
        });

        if (isset($result['error'])) {
            return redirect()->back()->with('error', $result['error']);
        }

        session()->forget('cart');
        return redirect()->route('pelanggan.orders')->with('success', 'Pesanan berhasil dibuat! Silakan unggah bukti pembayaran Anda di bawah ini.');
    }

    public function myOrders()
    {
        // Hanya memuat 25 pesanan terakhir agar tidak lambat
        $orders = Order::where('user_id', auth()->id())->orderBy('created_at', 'desc')->take(25)->get();
        return view('customer.orders.index', compact('orders'));
    }

    public function apiOrderStatus()
    {
        // Mengambil status dari 25 pesanan terakhir secara ringan
        $orders = Order::where('user_id', auth()->id())
                    ->select('id', 'status', 'pengiriman')
                    ->orderBy('created_at', 'desc')
                    ->take(25)
                    ->get();
        
        return response()->json($orders);
    }

    public function cancelOrder(Request $request, $id)
    {
        $request->validate([
            'cancel_reason' => 'required|string|max:255',
        ]);

        $result = DB::transaction(function () use ($request, $id) {
            $order = Order::where('id', $id)
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                return [
                    'error' => 'Pesanan tidak dapat dibatalkan karena sudah diproses.',
                ];
            }

            $orderDetails = OrderDetail::where('order_id', $order->id)->get();
            foreach ($orderDetails as $detail) {
                $menu = Menu::where('id', $detail->menu_id)->lockForUpdate()->first();
                if ($menu) {
                    $menu->increment('stock', $detail->jumlah);
                }
            }

            $order->update([
                'status' => 'dibatalkan',
                'cancel_reason' => $request->cancel_reason,
            ]);

            return ['success' => true];
        });

        if (isset($result['error'])) {
            return redirect()->back()->with('error', $result['error']);
        }

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function uploadBukti(Request $request, $id)
    {
        $order = Order::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        if (! in_array(strtolower((string) $order->payment_method), ['qris', 'transfer'], true)) {
            return redirect()->back()->with('error', 'Bukti pembayaran hanya dapat diunggah untuk metode pembayaran QRIS atau Transfer Bank.');
        }

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'bukti_pembayaran.required' => 'Silakan pilih file gambar bukti pembayaran.',
            'bukti_pembayaran.image' => 'File harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format gambar harus jpeg, png, atau jpg.',
            'bukti_pembayaran.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if (! $request->hasFile('bukti_pembayaran') || ! $request->file('bukti_pembayaran')->isValid()) {
            return redirect()->back()->with('error', 'Gagal mengunggah bukti.');
        }

        $newPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        if (! $newPath) {
            return redirect()->back()->with('error', 'Gagal mengunggah bukti.');
        }

        try {
            $uploadResult = DB::transaction(function () use ($order, $newPath) {
                $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

                if (! in_array(strtolower((string) $lockedOrder->payment_method), ['qris', 'transfer'], true)) {
                    throw new \RuntimeException('Metode pembayaran tidak mendukung unggah bukti.');
                }

                if ($lockedOrder->status !== 'pending') {
                    throw new \RuntimeException('Status pesanan tidak valid untuk unggah bukti.');
                }

                $oldPath = $lockedOrder->bukti_pembayaran;
                $isReupload = ! empty($oldPath);

                $lockedOrder->update(['bukti_pembayaran' => $newPath]);

                // Buat notifikasi untuk Admin hanya saat unggahan bukti pertama
                if (! $isReupload) {
                    Notification::create([
                        'title' => 'Bukti Pembayaran Diunggah!',
                        'message' => 'Pelanggan telah mengunggah bukti pembayaran untuk pesanan ' . $lockedOrder->order_code . '.',
                        'type' => 'order',
                        'is_read' => false,
                    ]);
                }

                return [
                    'oldPath' => $oldPath,
                    'isReupload' => $isReupload,
                ];
            });
        } catch (\Throwable $e) {
            // Hapus file baru yang sempat tersimpan agar tidak menjadi orphan; file lama tetap utuh
            if (Storage::disk('public')->exists($newPath)) {
                Storage::disk('public')->delete($newPath);
            }

            return redirect()->back()->with('error', 'Gagal mengunggah bukti pembayaran.');
        }

        // Hapus file lama hanya setelah file baru tersimpan dan database berhasil diperbarui
        $oldPath = $uploadResult['oldPath'];
        if ($uploadResult['isReupload'] && $oldPath !== $newPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $message = $uploadResult['isReupload']
            ? 'Bukti pembayaran berhasil diperbarui! Mohon tunggu verifikasi admin.'
            : 'Bukti pembayaran berhasil diunggah! Mohon tunggu verifikasi admin.';

        return redirect()->back()->with('success', $message);
    }

    public function receiveOrder($id)
    {
        $order = Order::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        // Bisa diterima jika status sedang diantar/shipping (ready) atau selesai (completed)
        if (! in_array($order->status, ['ready', 'completed'], true)) {
            return redirect()->back()->with('error', 'Pesanan belum dapat diterima karena status saat ini tidak valid.');
        }

        $order->update(['status' => 'diterima']);

        return redirect()->back()->with('success', 'Pesanan telah diterima. Silakan berikan ulasan Anda!');
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string',
        ]);

        $order = Order::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        if (! in_array($order->status, ['diterima', 'completed', 'selesai'], true)) {
            return redirect()->back()->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah diterima atau selesai.');
        }

        if (Review::where('order_id', $order->id)->exists()) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        Review::create([
            'user_id' => auth()->id(),
            'order_id' => $order->id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
