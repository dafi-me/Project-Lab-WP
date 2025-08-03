<?php

namespace App\Http\Controllers;

use App\Models\Cloth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewProfile(){
        $user = User::all();
        return view('admin.adminProfile', compact('user'));
    }

    public function viewDetail($id){
        $cloths = Cloth::find($id);
        return view('admin.detailCloth', ['cloths' => $cloths]);
    }

    public function viewAddItem(){
        return view('admin.itemAdd');
    }

    public function store(Request $request){
        $this->validate($request, [
            'name' => 'required | min:5 | max:20',
            'price' => 'required | min:1000',
            'qty' => 'required | min:1'
        ]);
        $cloth = new Cloth();
        $file = $request->file('file');
        $imagename = $file->getClientOriginalName();
        Storage::putFileAs('public/images/', $file, $imagename);
        $url = 'public/images/'.$imagename;

        $cloth->name = $request->name;
        $cloth->price = $request->price;
        $cloth->size = $request->desc;
        $cloth->qty = $request->qty;
        $cloth->img_url = $url;

        $cloth->save();

        return redirect()->back();
    }

    public function delete($id){
        $data = Cloth::find($id);
        $data->delete();
        return redirect('/homeAdmin');
    }
}
