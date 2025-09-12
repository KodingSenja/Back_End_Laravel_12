<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:5120'
        ]);

        // dd($validator->errors());

        if ($validator->fails()) {
            return response()->json([
                "message" => "Maaf Prodct Gagal Disimpan",
                "errors" => $validator->errors()
            ]);
        }

        // variable upload gambar
        $fileGambar = "default.png";

        // Upload Gambar
        if ($request->hasFile('gambar')) {
            $fileGambar = $request->file('gambar')->store('product','public');
        }

        //Simpan ke database lewat bantuan Model Product
        $simpanProduct = Product::create([
            'nama' => $request->nama,
            'harga'=> $request->harga,
            'deskripsi'=> $request->deskripsi,
            'gambar' => $fileGambar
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

    public function katalog(Request $request)
    {
        $cari = $request->query('cari');
        $harga = $request->query('harga');
        $peritems = $request->query('per_items');

        // dd([
        //     'cari' => $cari,
        //     'harga' => $harga,
        //     'page' => $page,
        // ]);
        
        // versi 1
        // $products = Product::where('nama','like','%' . $cari . '%')->paginate($peritems);

        // versi 2
        $query = Product::query();
        
        // jika ada perintah cari maka jalankan ini ;
        if ($cari) {
            $query->where('nama','like','%' . $cari . '%');
        }
        
        // jika ada perintah minimal harga maka jalankan ini ;
        if ($harga) {
            $query->where('harga','>=',$harga);
        }

        $products = $query->paginate($peritems);

        // lempar ke api
        return response()->json([
            "message" => "Data Produk Berhasil Ditampilkan",
            "products" => $products
        ]);
    }

    // method delete
    public function delete($id)
    {
        $product = Product::where('id', $id)->first();

        // cek ada apa gak jika tidak ada maka munculkan error
        if (!$product) {
            
            return response()->json([
                "message" => "Maaf Product ID yang anda inginkan tidak ada"
            ], 404);

        }

        // hapus gambar nya
        if ($product->gambar !== "default.png") {
            Storage::disk('public')->delete($product->gambar);
        }

        // jika ada maka di hapus
        $product->delete();

        return response()->json ([
            "message" => "Product berhasi dihapus",
            "product" => $product
        ]);

        
        
    }

    // method update
    public function update(Request $request, $id)
    {
        // 1. Cek ID Nya ada tidak di database
        $product = Product::where('id', $id)->first();
     
        // 2. [LEMPAR] jika tidak ada ID
        if (empty($product)) {
            return response()->json(['message'=> "Product Tidak ditemukan"],404);
        }

        // mengecek semua data di database
        // dd($request->all());

        // 3. Validasi isi form nya (nama, harga, deskripsi, gambar)
        $validator = Validator::make($request->all(),[
            'nama' => 'required|string',
            'harga' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:5120'
        ]);

        // 4. [LEMPAR] kalau kena validasi
        if ($validator->fails()) {
            return response()->json([
                "message" => "Maaf Product Gagal Disimpan",
                "errors" => $validator->errors()
            ]);

            // variabel file gambar
            $product->gambar = $fileGambar;
                    
        }

        // 5. Cek apakah ada perubahan gambar , jika ada upload gambar baru dan hapus gambar yang lama
        if ($request->hasFile('gambar')){
           
            //hapus gambar dulu
            if ($product->gambar !== "default.png") {
                storage::disk('public')->delete($product->gambar);
            }

            // Upload Gambar
            if ($request->hasFile('gambar')) {
                $fileGambar = $request->file('gambar')->store('product','public');
            }
        }


        // 6. Update Ke tabel Product
        $product->nama = $request->nama;
        $product->harga = $request->harga;
        $product->deskripsi = $request->deskripsi;
        $product->gambar = $fileGambar;
        $product->update();

        // 7. [LEMPAR] Kalau berhasil
        return response()->json([
            "status" => 'success',
            "message" => "Product Berhasil Diupdate",
            "data" => $product
        ]);
    }






}
