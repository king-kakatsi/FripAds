<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $products = Product::with('category')
        ->when($request->input('search'), function ($query, $search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        })
        ->when($request->input('category_id'), function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->when($request->input('min_price'), function ($query, $minPrice) {
            $query->where('price', '>=', $minPrice);
        })
        ->when($request->input('max_price'), function ($query, $maxPrice) {
            $query->where('price', '<=', $maxPrice);
        })
        ->when($request->input('location'), function ($query, $location) {
            $query->where('location', 'like', "%{$location}%");
        })
        ->latest()
        ->paginate(5)
        ->withQueryString();

        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // IMPORTANT: go to .env and set FILESYSTEM_DISK=public then run php artisan storage:link

        $messages = [];
        $allCorrect = true;

        try{

            $validatedFields = $request->validate([
                'title' => 'required|string|min:3|max:255',
                'category_id' => 'nullable|exists:categories,id',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'location' => 'nullable|string|max:255',
                'picture.*' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
                'rate' => 'nullable|numeric|min:0|max:5',
                'color' => 'nullable|string|max:255',
            ]);


            $validatedFields['rate'] = 3; // TODO: rating system
            $validatedFields['author_id'] = Auth::user()->id;



            if (!validateText($validatedFields['title'], regex: '/^(?=.*[A-Za-z])[_\-\w\s]+$/')){
                array_push($messages, 'Invalid title');
                $allCorrect = false;
            }


            $regex = "/\A(?!.*<)(?!.*>)(?!.*;--)(?!.*\bDROP\b)(?!.*\bUNION\b)(?!.*\bDELETE\b)(?!.*\bUPDATE\b)(?!.*\bINSERT\b)(?!.*\bSELECT\b)(?=.{0,600}\z)(?:[\p{L}\p{N}\p{P}\p{Zs}])+\z/";

            if ($validatedFields['description'] != null && !validateText($validatedFields['description'], minTextLimit:0, maxTextLimit: 600, regex: $regex)){

                array_push($messages, 'Invalid product description.');
                $allCorrect = false;
            }


            if ($validatedFields['location'] != null && !validateText($validatedFields['location'], minTextLimit:0, maxTextLimit: 255, regex: $regex)){

                array_push($messages, 'Invalid location.');
                $allCorrect = false;
            }



            if ($validatedFields['color'] != null && !validateText($validatedFields['color'], minTextLimit:0, maxTextLimit: 100, regex: $regex)){
                array_push($messages, 'Invalid color.');
                $allCorrect = false;
            }


            if ($request->hasFile('picture')) {

                $pictures = $request->file('picture');

                $newPaths = [];
                foreach($pictures as $picture){
                    if ($picture->isValid()) {
                        array_push($newPaths, $picture->store('pictures', 'public'));
                    }
                }

                $validatedFields['picture'] = $newPaths;
            } else {

                array_push($messages, 'Invalid file');
                $allCorrect = false;
            }

            if ($allCorrect){
                Product::create($validatedFields);
                return redirect()->route('products.index')->with('success', 'Ad created successfully');
            } else {

                var_dump($messages);
                exit(84);
                // return back()->withInput()->withErrors($messages);
            }

        } catch (Exception $ex){

            var_dump($messages);
            exit(84);
            // return back()->withInput()->withErrors($messages);
        }
    }




    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {

        return view('products.show', compact('product'));

    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        if(Auth::check() && (Auth::id() === $product->author_id || Auth::user()->is_admin)) {
            $categories = Category::all();
            $category = Category::find($product->category_id);
            return view('products.edit', compact('product', 'categories', 'category'));
        } else {

            // echo "Oops! It seems you can't access this action. Check if you're logged in or if you're this post's owner.";
            // exit(84);
            return back()->withInput()->withErrors("Oops! It seems you can't access this action. Check if you're logged in or if you're this post's owner.");
        }
    }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        if(Auth::check() && (Auth::id() === $product->author_id || Auth::user()->is_admin)) {

            $messages = [];
            $allCorrect = true;

            try{

                $validatedFields = $request->validate([
                    'title' => 'required|string|min:3|max:255',
                    'category_id' => 'nullable|exists:categories,id',
                    'picture.*' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
                    'description' => 'nullable|string|max:600',
                    'price' => 'required|numeric|min:0',
                    'location' => 'nullable|string|max:255',
                    'color' => 'nullable|string|max:255',
                ]);

                $validatedFields['author_id'] = Auth::user()->id;

                $regex = "/\A(?!.*<)(?!.*>)(?!.*;--)(?!.*\bDROP\b)(?!.*\bUNION\b)(?!.*\bDELETE\b)(?!.*\bUPDATE\b)(?!.*\bINSERT\b)(?!.*\bSELECT\b)(?=.{0,600}\z)(?:[\p{L}\p{N}\p{P}\p{Zs}])+\z/";


                if ($validatedFields['description'] != null && !validateText($validatedFields['description'], minTextLimit:0, maxTextLimit: 600, regex: $regex)){
                    array_push($messages, 'Invalid product description.');
                    $allCorrect = false;
                }


                if ($validatedFields['location'] != null && !validateText($validatedFields['location'], minTextLimit:0, maxTextLimit: 255, regex: $regex)){
                    array_push($messages, 'Invalid location.');
                    $allCorrect = false;
                }


                if ($validatedFields['color'] != null && !validateText($validatedFields['color'], minTextLimit:0, maxTextLimit: 100, regex: $regex)){
                    array_push($messages, 'Invalid color.');
                    $allCorrect = false;
                }

                if ($request->hasFile('picture')) {
                    // Delete old images
                    if ($product->picture) {
                        foreach ($product->picture as $oldPicture) {
                            Storage::disk('public')->delete($oldPicture);
                        }
                    }

                    $newPaths = [];

                    foreach($request->file('picture') as $picture) {
                        if ($picture->isValid()) {
                            $newPaths[] = $picture->store('pictures', 'public');
                        }
                    }

                    $validatedFields['picture'] = $newPaths;

                } else {
                    $validatedFields['picture'] = $product->picture;
                }


                    if ($allCorrect) {

                    $product->update($validatedFields);
                    return redirect()->route('products.index', $product)
                        ->with('success', 'Product updated successfully');

                } else {
                    var_dump($messages);
                    exit(84);
                    // return back()->withInput()->withErrors($messages);
                }

            } catch (Exception $ex) {

                var_dump($messages);
                exit(84);
                // return back()->withInput()->withErrors($messages);
            }

        } else {

            echo "Oops! It seems you can't perform this action. Check if you're logged in or if you're this post's owner.";
            exit(84);
            // return abort(403, "Oops! It seems you can't perform this action. Check if you're logged in or if you're this post's owner.");

            // return back()->withInput()->withErrors();
        }
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {

        if(Auth::check() && (Auth::id() === $product->author_id || Auth::user()->is_admin)) {

            if ($product->picture) {
                foreach ($product->picture as $picture) {
                    Storage::disk('public')->delete($picture);
                }
            }

            $product->delete();

            return redirect()->route('products.index')
            ->with('success', 'Ad deleted successfully');
        } else {

            echo "Oops! It seems you can't perform this action. Check if you're logged in or if you're this post's owner.";
            exit(84);
            // return back()->withInput()->withErrors("Oops! It seems you can't perform this action. Check if you're logged in or if you're this post's owner.");
        }

    }
}
