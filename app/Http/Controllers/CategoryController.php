<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{

    /**
     * Display a listing of the categories.
     */
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }


    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('categories.create');
    }


    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {

        $messages = [];

        try{
            $fields = $request->validate([
                'name' => ['required', 'min:3', 'max:60'],
                'description' =>'nullable|string|max:600',
            ]);

            if (!validateText($fields['name'], regex: '/^(?=.*[A-Za-z])[_\-\w\s]+$/')){
                array_push($messages, 'Invalid category name');
            }

            $regex = "/\A(?!.*<)(?!.*>)(?!.*;--)(?!.*\bDROP\b)(?!.*\bUNION\b)(?!.*\bDELETE\b)(?!.*\bUPDATE\b)(?!.*\bINSERT\b)(?!.*\bSELECT\b)(?=.{0,600}\z)(?:[\p{L}\p{N}\p{P}\p{Zs}])+\z/";
            if ($fields['description'] != null && !validateText($fields['description'], minTextLimit:0, maxTextLimit: 600, regex: $regex)){
                array_push($messages, 'Invalid category description. Check special characters');
            }


            if (validateText($fields['name'], regex: '/^(?=.*[A-Za-z])[_\-\w\s]+$/') && ( $fields['description'] == null || validateText($fields['description'], minTextLimit:0, maxTextLimit: 600, regex: $regex)))
            {
                Category::create($fields);
                return redirect()->route('categories.index')
                ->withSuccess('Category created successfully');
            } else {
                return back()->withInput()->withErrors($messages);
            }
        } catch (Exception $ex){

            // var_dump($messages);
            if (empty($messages)) {
                echo "Something went wrong. Check your inputs  and try again.";
            } else{
                var_dump($messages);
            }
            exit(84);
            // return back()->withInput()->withErrors($messages);
        }

    }


    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }


    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        if(Auth::check() && Auth::user()->is_admin) {
        $messages = [];
        try{
            $fields = $request->validate([
                'name' => ['required', 'min:3', 'max:60'],
                'description' =>'nullable|string|max:600',
            ]);

            if (!validateText($fields['name'], regex: '/^(?=.*[A-Za-z])[_\-\w\s]+$/')){
                array_push($messages, 'Invalid category name');
            }

            $regex = "/\A(?!.*<)(?!.*>)(?!.*;--)(?!.*\bDROP\b)(?!.*\bUNION\b)(?!.*\bDELETE\b)(?!.*\bUPDATE\b)(?!.*\bINSERT\b)(?!.*\bSELECT\b)(?=.{0,600}\z)(?:[\p{L}\p{N}\p{P}\p{Zs}])+\z/";
            if ($fields['description'] != null && !validateText($fields['description'], minTextLimit:0, maxTextLimit: 600, regex: $regex)){
                array_push($messages, 'Invalid category description. Check special characters');
            }


            if (validateText($fields['name'], regex: '/^(?=.*[A-Za-z])[_\-\w\s]+$/') && ( $fields['description'] == null || validateText($fields['description'], minTextLimit:0, maxTextLimit: 600, regex: $regex)))
            {
                $category->update($fields);
                return redirect()->route('categories.index')
                    ->withSuccess('Category updated successfully.');
            } else {
                return back()->withInput()->withErrors([$messages]);
            }
        } catch (Exception $ex){

            if (empty($messages)) {
                echo "Something went wrong. Check your inputs  and try again.";
            } else{
                var_dump($messages);
            }
            exit(84);
            // return back()->withInput()->withErrors($messages);
        }
    } else {
        echo "Oops! It seems you're not allowed to perform this action.";
            exit(84);
    }
    }


    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        if(Auth::check() && Auth::user()->is_admin) {
            $category->delete();

            return redirect()->route('categories.index')
                    ->withSuccess('success', 'Category deleted successfully.');
        } else {

            echo "Oops! It seems you're not allowed to perform this action.";
            exit(84);
        }
    }
}
