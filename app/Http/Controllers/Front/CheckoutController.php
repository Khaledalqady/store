<?php

namespace App\Http\Controllers\Front;

use App\Exceptions\InvalidOrderException;
use Throwable;
use App\Models\Order;
use App\Models\OrderItem;
use App\Events\OrderCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Cart\CartRepository;
use Monarobase\CountryList\CountryListFacade as Countries;

class CheckoutController extends Controller
{
    public function create(CartRepository $cart){
        if ($cart->get()->count() == 0){
            throw new InvalidOrderException('cart is empty');
        }
        return view('front.checkout',[
            'cart' => $cart,
            'countries' => Countries::getList('en'),
        ]);
    }

    public function store(Request $request,CartRepository $cart){

        $request->validate([
            'addr.billing.first_name' => ['required','string'],
            'addr.billing.last_name' => ['required','string'],
            'addr.billing.email' => ['required','string'],
            'addr.billing.phone_number' => ['required','string'],
            'addr.billing.city' => ['required','string'],

        ]);

        $items = $cart->get()->groupBy('product.store_id')->all();


    DB::beginTransaction();
    try {
        foreach($items as $store_id => $cart_items){
        $order = Order::create([
            'store_id' => $store_id,
            'user_id' => Auth::id(),
            'payment_method' => 'cod',
        ]);

        foreach($cart_items as $item){
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' =>$item->product->price,
                'quantity' => $item->quantity
            ]);
        }

        foreach ($request->post('addr') as $type => $address){
            $address['type'] = $type;
            unset($address['phone_number']);
            $order->addresses()->create($address);
        }
         event(new OrderCreated($order));
    }
    //   $cart->empty();

        DB::commit();

        // event('order.created',$order, Auth::user());
        event(new OrderCreated($order));

    } catch (Throwable $e){
        DB::rollBack();
        throw $e;
    }
     return redirect()->route('orders.payments.create', $order->id);
}
}

