<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\City;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class CategoryController extends Controller
{
    public function AllCategory(){
        $category = Category::latest()->get();
        return view('admin.backend.category.all_category',compact('category'));
    }

    public function AddCategory(){
        return view('admin.backend.category.add_category');

    } 

    public function StoreCategory(Request $request){
        if($request->file('image')){
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300,300)->save(public_path('uploads/category/'.$name_gen));
            $save_url = 'uploads/category/'.$name_gen;

            Category::create([
                'category_name' => $request->category_name,
                'image' => $save_url

            ]);

        }

        $notification = array(
            'message' => 'Category inserted successfully',
            'alert-type' => 'success'
        );


        return redirect()->route('all.category')->with($notification);

    }


    public function EditCategory($id){

        $category = Category::find($id);
        return view('admin.backend.category.edit_category',compact('category'));

    }

    public function UpdateCategory(Request $request){

        $cat_id = $request->id;

        if($request->file('image')){
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(300,300)->save(public_path('uploads/category/'.$name_gen));
            $save_url = 'uploads/category/'.$name_gen;

            Category::find($cat_id)->update([
                'category_name' => $request->category_name,
                'image' => $save_url

            ]);

            $notification = array(
                'message' => 'Category updated successfully',
                'alert-type' => 'success'
            );

        }else{
            Category::find($cat_id)->update([
                'category_name' => $request->category_name,

            ]);

            $notification = array(
                'message' => 'Category updated successfully',
                'alert-type' => 'success'
            );
        }




        return redirect()->route('all.category')->with($notification);
    }

    public function DeleteCategory($id){
        $item = Category::find($id);
        $img = $item->image;
        unlink($img);
        Category::find($id)->delete();
        $notification = array(
                'message' => 'Category deleted successfully',
                'alert-type' => 'success'
            );
        return redirect()->back()->with($notification);    
    }

    public function AllCity(){
        $city = City::latest()->get();
        return view('admin.backend.city.all_city',compact('city'));
    }

    public function StoreCity(Request $request){

        City::create([
                'city_name' => $request->city_name,
                'city_slug' => strtolower(str_replace(' ','-',$request->city_name))

        ]);

        $notification = array(
            'message' => 'City inserted successfully',
            'alert-type' => 'success'
        );


        return redirect()->back()->with($notification);

    }

    public function EditCity($id){
        $city = City::find($id);
        return response()->json($city);

    }

    public function UpdateCity(Request $request){

        $city_id = $request->city_id;


        City::find($city_id)->update([
                'city_name' => $request->city_name,
                'city_slug' => strtolower(str_replace(' ','-',$request->city_name))

        ]);

        $notification = array(
            'message' => 'City updated successfully',
            'alert-type' => 'success'
        );


        return redirect()->back()->with($notification);

    }


    public function DeleteCity($id){

        City::find($id)->delete();

        $notification = array(
            'message' => 'City deleted successfully',
            'alert-type' => 'success'
        );


        return redirect()->back()->with($notification);

    }


    public function getClient($id){
        $city = City::find($id);
        
        return response()->json($city->clients);

    }


    public function getMenu($id){
        $client = Client::find($id);
        
        return response()->json($client->menus);
    }


}
