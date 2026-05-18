<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout(Request $request) 
    {
        $request->validate([
            'items' =>'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {
            $totalPrice = 0;

            foreach ($request->items as $item) {
                $book =
                    Book::find(
                        $item['id']
                    );

                if (!$book) {
                    return response()
                        ->json([
                            'message'
                            =>
                            'Book tidak ditemukan'
                        ], 404);
                }

                if ($book->stock < $item['qty']) {
                    return response()
                        ->json([
                            'message'
                            =>
                            "Stock {$book->title} tidak cukup"
                        ], 400);
                }

                $totalPrice += $book->price * $item['qty'];
            }

            $order =
                Order::create([
                    'user_id' => auth()->id(),

                    'total_price' => $totalPrice,

                    'status' => 'pending',
                ]);

            foreach (
                $request->items
                as $item
            ) {

                $book =
                    Book::find($item['id']);

                OrderItem::create([
                    'order_id' => $order->id,

                    'book_id' => $book->id,

                    'qty' => $item['qty'],

                    'price' => $book->price,
                ]);

                $book->update([
                    'stock' => $book->stock - $item['qty']
                ]);
            }

            DB::commit();

            return response()
                ->json([
                    'message' => 'Checkout berhasil',
                    'order' => $order,
                ]);

        } catch (
            \Exception $e
        ) {

            DB::rollBack();

            return response()
                ->json([
                    'message' => $e->getMessage()
                ], 500);
        }
    }

    public function myOrders()
    {
        $orders =
            Order::with('items.book') ->where('user_id',auth()->id())
            ->orderBy('id', 'asc')
            ->get();

        return response()
            ->json($orders);
    }

    public function index()
    {
        $orders =
            Order::with(['user','items.book'])
            ->orderBy('id', 'asc')
            ->get();

        return response()
            ->json($orders);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return response()
            ->json([
                'message' => 'Status updated'
            ]);
    }
}