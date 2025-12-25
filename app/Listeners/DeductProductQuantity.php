<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Throwable;

class DeductProductQuantity
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $order = $event->order;
        // update products set quantity = quantity - ?
    //    foreach ($order->products as $product){
    //     $product->decrement('quantity',$product->pivot->quantity);

    //      if ($product->quantity >= $product->pivot->quantity) {
    //     $product->decrement('quantity', $product->pivot->quantity);
    // } else {
    //     // Set to 0 instead of going negative
    //     $product->update(['quantity' => 0]);
    // }
    //         //   Product::where('id','=',$item->product_id)
    //         //   ->update([
    //         //     'quantity' => DB::raw("quantity -  {$item->quantity}")
    //         //   ]);
    //    }
    // }

    $order->load('products');
    
    foreach ($order->products as $product) {
        // Safety check before accessing pivot
        if ($product->pivot && $product->pivot->quantity) {
            $product->decrement('quantity', $product->pivot->quantity);
        }
    }
    // foreach ($order->products as $product) {
    // $decrementBy = $product->pivot->quantity;

    // if ($product->quantity >= $decrementBy) {
    //     $product->decrement('quantity', $decrementBy);
    // } else {
    //     // Not enough stock → just set to 0
    //     $product->update(['quantity' => 0]);
    // }
}

// try {
//     foreach($order->products as $product){
//         $product->decrement('quantity',$product->order_item->quantity);

//     }catch(Throwable $e){

//     }
// }
} 

