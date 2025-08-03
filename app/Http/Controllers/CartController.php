<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartDetail;
use App\Models\CartProduct;
use App\Models\Cloth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function viewCart($id){
        $carts=DB::table('cart_details')
        ->select('cloth_id','cart_details.id','name','quantity','price','img_url')
        ->join('carts','carts.id','=','cart_details.cart_id')
        ->join('users','users.id','=','carts.user_id')
        ->join('cloths','cloths.id','=','cart_details.cloth_id')
        ->where('carts.user_id',$id)->get();
        $cart=DB::table('carts')->where('user_id',$id)->first();
        $cart_id=$cart->id;
        return view('cart', compact('carts','cart_id'));
    }

    public function addCart(Request $request, $id){
        $this->validate($request, [
            'qty'=>'required | min:1'
        ]);

            $user=Auth::user()->id;
            $quantity=$request->qty;

           $cart_id = DB::table('carts')->where('user_id',$user)->value('id');
           DB::table('cart_details')->insert([
               'cart_id'=>$cart_id,
               'cloth_id' => $id,
               'quantity'=>$quantity
           ]);


           return redirect()->back();
    }

    public function transaction($cart){
        $user=Auth::user()->id;
        $cart_details = DB::table('cart_details')->where('cart_id',$cart)->get();
        $transaction_id= DB::table('transactions')->insertGetId([
            'user_id'=>$user
        ]);

        foreach ($cart_details as $cart_detail) {

            $cloth_id= DB::table('cloths')
                ->select('id')
                ->where('id',$cart_detail->cloth_id)->first();

            DB::table('transaction_details')->insert([
                'transaction_id'=>$transaction_id,
                'cloth_id'=>$cloth_id->id,
                'quantity'=>$cart_detail->quantity
            ]);
        }

        DB::table('cart_details')->where('cart_id',$cart)->delete();

        return redirect()->back();
    }

    public function delete($id){
        DB::table('cart_details')
            ->join('carts','carts.id','=','cart_details.cart_id')
            ->where('cart_details.id',$id)->delete();

        return redirect()->back();
    }

    public function editCart(Request $request, $id)
    {
        $cart_details_id = DB::table('cart_details')
        ->join('cloths','cloths.id','=','cart_details.cloth_id')
        ->where('cart_details.cloth_id',$id)->value('cart_details.id');
        $cart_details = CartDetail::find($cart_details_id);
        // dd($cart_details);
        $cart_details->quantity = $request->qty;
        $cart_details->save();
        return redirect()->back();

        // $cart_details->quantity = $request->qty;


    }

    public function historyPage($userID){
        $transaction_details = DB::table('transactions')
            ->join('transaction_details','transactions.id','=','transaction_details.transaction_id')
            ->join('users','users.id','=','transactions.user_id')
            ->join('cloths','cloths.id','=','transaction_details.cloth_id')
            ->where('transactions.user_id',$userID)->get();

        $transactions = DB::table('transactions')->where('transactions.user_id',$userID)->get();

        return view('historyTransaction',compact('transactions','transaction_details'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
