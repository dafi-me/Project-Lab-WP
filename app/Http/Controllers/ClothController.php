<?php

namespace App\Http\Controllers;

use App\Models\Cloth;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClothController extends Controller
{
    public function viewHome(User $user){

        if(Auth::id($user->id) == 1){
            $users = $user->id;
            $cloth = Cloth::paginate(8);
            return view('admin.homeAdmin', compact('cloth', 'users'));

        }
        else if(Auth::id($user->id) > 1){
            $users = $user->id;
            $cloth = Cloth::paginate(8);
            return view('home', compact('cloth', 'users'));
        }
        else if(Auth::id($user->id) < 1){
            $users = $user->id;
            $cloth = Cloth::paginate(8);
            return view('home', compact('cloth', 'users'));
        }
        else {
            return redirect('/');
        }
    }

    public function viewDetail($id){
        $cloths = Cloth::find($id);
        return view('detailCloth', ['cloths' => $cloths]);
    }

    public function userSearch(){
        return view('userSearch');
    }

    public function searchProduct(Request $request){

        $search_input = $request->title;
        $search_product = Cloth::where('name','LIKE',"%$search_input%")->paginate(8)->withQueryString();

        return view('search' , compact('search_product'));
    }

    public function adminSearch(){
        return view('admin.adminSearch');
    }

    public function searchProductAdmin(Request $request){

        $search_input = $request->title;
        $search_product = Cloth::where('name','LIKE',"%$search_input%")->paginate(8)->withQueryString();

        return view('admin.search' , compact('search_product'));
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
    public function edit($id)
    {
        //
    }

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
