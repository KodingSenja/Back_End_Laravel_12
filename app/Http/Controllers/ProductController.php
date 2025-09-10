<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function simpan(Request $request)
    // method Post
    {
        // Validasi (Validator)
        $validator = Validator::make($request->all(),[
            'nama' => 'required|string',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable|string'
        ]);

        // dd($validator->errors());

        if ($validator->fails()) {
            return response()->json([
                "message" => "Maaf Prodct Gagal Disimpan",
                "errors" => $validator->errors()
            ]);
        }

        //Simpan ke database lewat bantuan Model Product
        $simpanProduct = Product::create([
            'nama' => $request->nama,
            'harga'=> $request->harga,
            'deskripsi'=> $request->deskripsi
        ]);

        //Lempar Ke API
        return response()->json([
            "message"=> "Product Berhasil Disimpan",
            "product" => $simpanProduct
        ]);

    }

    // method Get
    public function index(Request $request)
    {
        //ambil semua data dari Model
        // $products = Product::all();

        // ambil data versi pagination
        // $products = Product::paginate(2);

        // ambil data tertentu
        // $products = Product::where('harga','>=',350000)->get();

        // // ambil data awal menggunakan first
        // $products = Product::where('harga','>=',300000)->first();


        // ambil data 1 doang berdasarkan ID
        // $products = Product::where('id',3)->first();


        // cari data berdasarkan nama
        $cari = $request->query('cari');
        $products = Product::where('nama','like','%' .$cari . '%')->get();

       //lempar ke api
       return response()->json ([
        "message" =>"Data Berhasil di Tampilkan",
        "products" => $products
       ]);
    }


    public function detail($id)
    {
     
        $product = Product::where('id', $id)->first();

        return response()->json([
            "message" => "Product Detail Berhasil Ditampilkan",
            "product" => $product
        ]);
    }


}
