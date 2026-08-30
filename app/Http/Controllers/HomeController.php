<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;                    // represents the posts table
use App\Models\User;                    // represents the users table
use Illuminate\Support\Facades\Auth;    // this class handles user authentication

class HomeController extends Controller
{
    private $post;
    private $user;

    public function __construct(Post $post, User $user)
    {
        $this->post = $post;
        $this->user = $user;
    }

    public function index()
    {
        $home_posts = $this->getHomePosts();
        $suggested_users = $this->getSuggestedUsers();

        return view('users.home')
            ->with('home_posts', $home_posts)
            ->with('suggested_users', $suggested_users);
    }

    # get the posts of the users that the Auth user is following
    private function getHomePosts()
    {
        $all_posts = $this->post->latest()->get(); // get all the posts from posts table
        $home_posts = []; // an array that will handle all the posts from the user that the Auth user is following

        foreach($all_posts as $post){
            # if the owner of the post is followed OR the owner of the post is the logged in user, add it to home_posts[]
            if($post->user->isFollowed() || $post->user->id === Auth::user()->id){
                $home_posts[] = $post;
            }
        }

        return $home_posts; // return the values of the $home_posts

    }

    /**
     * This method is responsible for retrieving all the users
     * That the current loging (Auth USER) is not yet following
     */
    private function getSuggestedUsers(){
        $all_users = $this->user->all()->except(Auth::user()->id);

        # this array will hold the lists of users that the current login users are not yet following
        $suggested_users = [];

        foreach ($all_users as $user) {
            # We will use the custom function we have
            # in the user model called 'isFollowed()'
            if(!$user->isFollowed()) {
                $suggested_users[] = $user;
            } 
        }

        return $suggested_users;
    }

    public function search(Request $request)
    {
        $users = $this->user->where('name', 'like', '%'.$request->search.'%')->get();

        return view('users.search')
                    ->with('users', $users)
                    ->with('search', $request->search);
    }
}
