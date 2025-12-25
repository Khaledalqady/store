<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Observers\CartObserver;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $fillable = [
        'cookie_id' , 'user_id' , 'product_id','quantity','options'
    ];

    // using events to observe model changes
    //creating. , created , updating , updated , saving , saved , deleting , deleted 
    //, restoring , restored

    protected static function booted(){

        static::observe(CartObserver::class);

        static::addGlobalScope('cookie_id', function(Builder $builder){
            $builder->where('cookie_id','=',Cart::getCookieId());

        });
        // static::creating(function(Cart $cart){
        //     $cart->id = Str::uuid();

        // });
    }

     public  static function getCookieId()
    {
        $cookie_id = Cookie::get('cart_id');
        if(!$cookie_id){
            $cookie_id = Str::uuid();     
            Cookie::queue('cart_id', $cookie_id, 60 * 24 * 30); 
           }
           return $cookie_id;
        
        }
        public function user(){
            return $this->belongsTo(User::class)->withDefault([
                'name' => 'Guest'
            ]);
        }

        public function product(){
            return $this->belongsTo(Product::class);
        }

    }

