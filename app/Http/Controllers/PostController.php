<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    private $post;
    private $category;

    public function __construct(Post $post, Category $category)
    {
        $this->post = $post;
        $this->category = $category;
    }

    public function create()
    {
        $all_categories = $this->category->all();

        return view('users.posts.create')->with('all_categories', $all_categories);
    }

    public function store(Request $request) {
        // 1. Validate all form data
        $request->validate([
            'category' => 'required|array|between:1,3',
            'description' => 'required|max:1000',
            'image' => 'required|mimes:jpeg,jpg,png,gif|max:1048'
        ]);

        // 2. Save the post
        $this->post->user_id = Auth::user()->id;
        $this->post->image = 'data:image/' . $request->image->extension() . 
                             ';base64,' . base64_encode(file_get_contents($request->image));
        $this->post->description = $request->description;
        $this->post->save();

        // 3. Save the categories to the category_post table
        foreach ($request->category as $category_id) {
            $category_post[] = ['category_id' => $category_id];
            /** 
             * $category_post = [
             * ['category_id' => 1],
             * ['category_id' => 2],
             * ['category_id' => 3]
             * ];
            */
        }

        $this->post->categoryPost()->createMany($category_post);
        /** 
         * After the $this->post->categoryPost()
         * $category_post = [
         * ['category_id' => 1. 'post_id' => 1],
         * ['category_id' => 2. 'post_id' => 1],
         * ['category_id' => 3. 'post_id' => 1],
         * ];
         * /*/
        // 4. Go back to homepage
        return redirect()->route('index');
    }

    /**
     * This is the method that is use to open the 'Show Post Page' -> show.blade.php
     */
    public function show($post_id){
        # similar as: "SELECT * FROM posts WHERE id = $post_id;
        $post = $this->post->findOrFail($post_id); # search for specific base on post id
        return view('users.posts.show')
            ->with('post', $post);
    }

     /**
     * This method is resposible for making changes to the post details
     */
    public function edit($post_id){
        # first source of data
        # the details of the post
        $post = $this->post->findOrFail($post_id);
         /**
        * If the Auth USER is NOT THE OWNER of the post, redirect to the homepage
         */
        if (Auth::user()->id != $post->user->id) {
            return redirect()->route('index');
        }

         /**
        * Get all the categories from categories table
         */

        # Second source of data
        # All categories that we have in the ccategories table
        $all_categories = $this->category->all();

         /**
        * Get all the category IDs of this post. Save it in an array
         */

        # Third source of data
        $selected_categories = [];
        foreach ($post->categoryPost as $category_post) {
            $selected_categories[] = $category_post->category_id;
        }

        # We pass all the 3 sources of data to the edit.blade.php file
        return view('users.posts.edit')
            ->with('post', $post) #the first data
            ->with('all_categories', $all_categories) # second data
            ->with('selected_categories', $selected_categories); #third data
    }

    /**
     * We need to create an update method/function that will be use
     */

    public function update(Request $request, $post_id){
         /**
        * Get all the category IDs of this post. Save it in an array
         */
        $request->validate([
            'category' => 'required|array|between:1,3',
            'description' => 'required|min:1|max:1000',
            'image' => 'mimes:jpg,jpeg,png,gif|max:1048'
        ]);

        $post = $this->post->findOrFail($post_id);
        $post->description = $request->description;

        if($request->image) {
            $post->image = 'data:image/' . $request->image->extension() . ';base64,' . base64_encode(file_get_contents($request->image));
        }
        $post->save();

        $post->categoryPost()->delete();

        foreach ($request->category as $category_id) {
            $category_post[] = ['category_id' => $category_id];
        }
        $post->categoryPost()->createMany($category_post);

        return redirect()->route('post.show', $post_id);
    }

    public function destroy($post_id)
    {
       
        $post = $this->post->findOrFail($post_id);

        // this will give normal user capability to totally delete their own post
        $post->forceDelete();

        return redirect()->route('index');
    }
}
