<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getProduct(){
        $product=Product::with('user')->get();
        return apiResponse($product,200,'get product successfully');
    }
    public function getProductById($id){
        $product= Product::with('user')->findOrFail($id);
        return apiResponse($product,200,'get product successfully');
    }
    public function addProduct(Request $req){
        $product=$req->validate([
            'pro_name'=>'required',
            'description'=>'nullable',
            
        ]);
        $product['user_id']=$req->user_id;
        if($req->hasFile('image')){
            $file=$req->file('image');
            $fileName=time().'_'.$file->getClientOriginalName();
            $file->move('image/',$fileName);
            $product['image']=url('image/'.$fileName);
        }
        Product::create($product);
        return apiResponse($product,201,'add product successfully');

    }
}
