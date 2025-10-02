<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(5)->appends(['search' => $request->input('status')]);
        return view('pages.admin.orders', compact('orders'));
    }

    public function createOrder($id)
    {

        Order::create([
            'user_id' => auth()->id(),
            'course_id' => $id,
        ]);

        return redirect()->route('profile');
    }

    public function updateOrder(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required',
            'reason' => 'nullable',
        ]);

        if ($request->input('status') != 'отклонен') {
            $data['reason'] = null;
        }

        if ($request->input('status') === 'отклонен') {
            if (empty($request->input('reason'))) {
                return redirect()->back()->withErrors(['reason' => 'комментарий не указан']);
            }
        }

        $order = Order::findOrFail($id);
        $order->update($data);

        return redirect()->route('orders.index');
    }

    public function editOrder($id)
    {
        $order = Order::findOrFail($id);
        return view('pages.admin.editOrder', compact('order'));
    }



}
