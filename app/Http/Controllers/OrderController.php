<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Kullanıcının siparişlerini listele
    public function index()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->get();

        return response()->json([
            'success' => true,
            'message' => 'Siparişler listelendi',
            'data' => $orders,
            'errors' => []
        ]);
    }

    // Sipariş detayı
    public function show($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş bulunamadı',
                'data' => null,
                'errors' => []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sipariş detayı',
            'data' => $order,
            'errors' => []
        ]);
    }

    // Sipariş oluştur
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $userId = Auth::id();

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                if (!$product || $product->stock_quantity < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Stokta yeterli ürün yok: ' . ($product->name ?? 'Bilinmeyen ürün'),
                        'data' => null,
                        'errors' => []
                    ], 422);
                }

                $totalAmount += $product->price * $item['quantity'];

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ];
            }

            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            foreach ($orderItems as $orderItem) {
                $order->items()->create($orderItem);

                // Stok güncelle
                $product = Product::find($orderItem['product_id']);
                $product->stock_quantity -= $orderItem['quantity'];
                $product->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla oluşturuldu',
                'data' => $order->load('items.product'),
                'errors' => []
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Sipariş oluşturulurken hata oluştu',
                'data' => null,
                'errors' => [$e->getMessage()]
            ], 500);
        }
    }
}
