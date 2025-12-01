<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Member;
use App\Models\Category;
use App\Models\Orders;
use App\Models\OrderDetails;

class OrdersController extends Controller
{
    public function form()
    {
        $products = Product::all();
        $Members  = Member::all();

        return view('order.form', compact('products', 'Members'));
    }

    // ===========================
    // STORE PESANAN
    // ===========================
    public function store(Request $request)
    {

//         if (!$request->ajax()) {
//     return response()->json(['success' => false, 'msg' => 'Not AJAX'], 400);
// }

        $payload = json_decode($request->order_payload, true);

      $order = Orders::create([
    'member_id' => $request->member_id,
    'user_id'   => 1, // default user
    'invoice'   => 'INV-' . time(),
    'total'     => $payload['total']
]);


        // 2. Simpan detail item
        foreach ($payload['items'] as $item) {
            OrderDetails::create([
                'order_id'   => $order->id,
                'product_id' => $item['id'],
                'quantity'   => $item['qty'],
                'price'      => $item['price']
            ]);
        }

        // 3. Redirect ke print
        return redirect()->route('order.print', $order->id);

    }

    // ===========================
    // HALAMAN PRINT
    // ===========================
    public function print($id)
{
    // Ambil order beserta member & details beserta product
    $order = Orders::with('member', 'details.product')->findOrFail($id);

    return view('order.print', compact('order'));
}

}
