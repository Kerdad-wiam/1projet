<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\Routing\Matcher\RedirectableUrlMatcher;

class productsController extends Controller
{
    function productsList(){
        $products= Product::all();
        return view('products',data:compact('products'));
    }

    function afficherProd($id){
        $product= Product::find($id);
        return view('product',data:compact('product'));

    }

    function addprod(){
        return view ('productAdd');
    }

    function store(Request $form){
        //reccuperer data depuis form
        Product::create([
                'titre'=>$form->article,
                'prix'=>$form->prix
            ]);
            return Redirect()->route('prd');
    }

    function editProd($id){
    $product = Product::find($id);
    return view('productModifey', compact('product'));
}

function updateProd(Request $data){
   $id = $data ->input('id');
    $product = Product::findOrFail($id);

    $product->update([
        'titre' => $data->article,
        'prix' => $data->prix
    ]);

    return Redirect()->route('prd')
    ->with('success', 'produit a ete modifier avec success');

}

function deleteProd($id){
    $product = Product::findOrFail($id);
    $product->delete();
    return redirect('/products')
    ->with('success', 'produit est supprimer');

}
}
