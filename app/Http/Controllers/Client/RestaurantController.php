<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use App\Models\Category;
use App\Models\City;
use App\Models\Gallery;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver; 
use App\Models\Menu;
use App\Models\Product;
use Carbon\Carbon;
use Haruncpi\LaravelIdGenerator\IdGenerator;

class RestaurantController extends Controller
{
    public function AllMenu(){
        $id = Auth::guard('client')->id();
        $menu = Menu::where('client_id',$id)->orderBy('id','desc')->get();
        return view('client.backend.menu.all_menu', compact('menu'));
    }

    public function AddMenu(){
        return view('client.backend.menu.add_menu');
    }

    public function StoreMenu(Request $request){
        if($request->file('image')){
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300,300)->save(public_path('uploads/menu/'.$name_gen));
            $save_url = 'uploads/menu/'.$name_gen;

            Menu::create([
                'menu_name' => $request->menu_name,
                'image' => $save_url,
                'client_id' => Auth::guard('client')->id(),

            ]);

        }

        $notification = array(
            'message' => 'Menu inserted successfully',
            'alert-type' => 'success'
        );


        return redirect()->route('all.menu')->with($notification);

    }


    public function EditMenu($id){

        $menu = Menu::find($id);
        return view('client.backend.menu.edit_menu',compact('menu'));

    }

    public function UpdateMenu(Request $request){

        $menu_id = $request->id;

        if($request->file('image')){
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300,300)->save(public_path('uploads/menu/'.$name_gen));
            $save_url = 'uploads/menu/'.$name_gen;

            Menu::find($menu_id)->update([
                'menu_name' => $request->menu_name,
                'image' => $save_url

            ]);

            $notification = array(
                'message' => 'Menu updated successfully',
                'alert-type' => 'success'
            );

        }else{
            Menu::find($menu_id)->update([
                'menu_name' => $request->menu_name,

            ]);

            $notification = array(
                'message' => 'Menu updated successfully',
                'alert-type' => 'success'
            );
        }




        return redirect()->route('all.menu')->with($notification);
    }

    public function DeleteMenu($id){
        $item = Menu::find($id);
        $img = $item->image;
        unlink($img);
        Menu::find($id)->delete();
        $notification = array(
                'message' => 'Menu deleted successfully',
                'alert-type' => 'success'
            );
        return redirect()->back()->with($notification);    
    }

    public function AllProduct(){
        $id = Auth::guard('client')->id();

        $product = Product::where('client_id',$id)->orderBy('id','desc')->get();
        return view('client.backend.product.all_product', compact('product'));
    }

    public function AddProduct(Request $request){
        $client_id = Auth::guard('client')->id();
        $category = Category::latest()->get();
        $city = City::latest()->get();
        $menu = Menu::where('client_id',$client_id)->orderBy('id','desc')->get();

        return view('client.backend.product.add_product', compact('category','city','menu'));

    }


    public function StoreProduct(Request $request){

        $pcode = IdGenerator::generate(['table'=>'products', 'field'=>'code', 'length' => 5, 'prefix' => 'PC']);

            if($request->file('image')){
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300,300)->save(public_path('uploads/product/'.$name_gen));
            $save_url = 'uploads/product/'.$name_gen;

            Product::create([
                'name' => $request->name,
                'slug' => strtolower(str_replace(' ','-',$request->name)),
                'category_id' =>$request->category_id,
                'city_id' => $request->city_id,
                'menu_id' => $request->menu_id,
                'code' => $pcode,
                'qty' => $request->qty,
                'size' => $request->size,
                'price' => $request->price,
                'discount_price' => $request->discount_price,
                'client_id' => Auth::guard('client')->id(),
                'most_popular' => $request->most_popular,
                'best_seller' => $request->best_seller,
                'status' => 1,
                'created_at' => Carbon::now(),
                'image' => $save_url

            ]);

        }

        $notification = array(
            'message' => 'Menu inserted successfully',
            'alert-type' => 'success'
        );


        return redirect()->route('all.product')->with($notification);

    }

    public function EditProduct($id){
        $client_id = Auth::guard('client')->id();
        $category = Category::latest()->get();
        $city = City::latest()->get();
        $menu = Menu::where('client_id',$client_id)->latest()->get();
        $product = Product::find($id);
        return view('client.backend.product.edit_product', compact('category','city','menu','product'));

    }

    public function UpdateProduct(Request $request){

        $prod_id = $request->id;

            if($request->file('image')){
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300,300)->save(public_path('uploads/product/'.$name_gen));
            $save_url = 'uploads/product/'.$name_gen;

            Product::find($prod_id)->update([
                'name' => $request->name,
                'slug' => strtolower(str_replace(' ','-',$request->name)),
                'category_id' =>$request->category_id,
                'city_id' => $request->city_id,
                'menu_id' => $request->menu_id,
                'qty' => $request->qty,
                'size' => $request->size,
                'price' => $request->price,
                'discount_price' => $request->discount_price,
                'most_popular' => $request->most_popular,
                'best_seller' => $request->best_seller,
                'created_at' => Carbon::now(),
                'image' => $save_url

            ]);

            

        }else{


            Product::find($prod_id)->update([
                'name' => $request->name,
                'slug' => strtolower(str_replace(' ','-',$request->name)),
                'category_id' =>$request->category_id,
                'city_id' => $request->city_id,
                'menu_id' => $request->menu_id,
                'qty' => $request->qty,
                'size' => $request->size,
                'price' => $request->price,
                'discount_price' => $request->discount_price,
                'most_popular' => $request->most_popular,
                'best_seller' => $request->best_seller,
                'created_at' => Carbon::now(),
                

            ]);



        }


        $notification = array(
                        'message' => 'Product updated successfully',
                        'alert-type' => 'success'
                    );


        return redirect()->route('all.product')->with($notification);

    }

    public function DeleteProduct($id){
        $product = Product::find($id);
        $img = $product->image;
        unlink($img);
        Product::find($id)->delete();
        $notification = array(
                'message' => 'Product deleted successfully',
                'alert-type' => 'success'
            );
        return redirect()->back()->with($notification);  
    }


    public function ChangeStatus(Request $request){
        $product = Product::find($request->product_id);
        $product->status = $request->status;
        $product->save();
        return response()->json(['success' => 'Status chnaged successfully']);
    }


    public function AllGallery(){
        $client_id = Auth::guard('client')->id();
        $gallery = Gallery::where('client_id',$client_id)->latest()->get();
        return view('client.backend.gallery.all_gallery', compact('gallery'));
    }

    public function AddGallery(){
        
        return view('client.backend.gallery.add_gallery');
    }

    public function StoreGallery(Request $request){
        $images = $request->file('gallery_img');
        foreach($images as $image){
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(800,800)->save(public_path('uploads/gallery/'.$name_gen));
            $save_url = 'uploads/gallery/'.$name_gen;

            Gallery::insert([
                'client_id' => Auth::guard('client')->id(),
                'gallery_img' => $save_url

            ]);
        }

        $notification = array(
                'message' => 'Gallery inserted successfully',
                'alert-type' => 'success'
            );
        return redirect()->route('all.gallery')->with($notification);  


    }

    public function EditGallery($id){
        $gallery = Gallery::find($id);
        return view('client.backend.gallery.edit_gallery', compact('gallery'));
    }


    public function UpdateGallery(Request $request){

        $gallery_id = $request->id;

        if($request->file('gallery_img')){
            $image = $request->file('gallery_img');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(800,800)->save(public_path('uploads/gallery/'.$name_gen));
            $save_url = 'uploads/gallery/'.$name_gen;

            $gallery = Gallery::find($gallery_id);
            if($gallery->gallery_img){
                $img = $gallery->gallery_img;
                unlink($img);
            }

            $gallery->update([
                'gallery_img' => $save_url

            ]);

            $notification = array(
                'message' => 'Gallery image updated successfully',
                'alert-type' => 'success'
            );

        }else{

            $notification = array(
                'message' => 'No gallery image selected',
                'alert-type' => 'info'
            );
        }




        return redirect()->route('all.gallery')->with($notification);
    }


    public function Deletegallery($id){
        $gallery = Gallery::find($id);
        $img = $gallery->gallery_img;
        unlink($img);
        Gallery::find($id)->delete();
        $notification = array(
                'message' => 'gallery deleted successfully',
                'alert-type' => 'success'
            );
        return redirect()->back()->with($notification);  
    }

}
