<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    private $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    public function store(Request $request, $post_id)
    {
        $request->validate(
            [
                'comment_body' . $post_id => 'required|max:150',
            ],
            [
                'comment_body' . $post_id . '.required' => 'You cannot submit an empty comment',
                'comment_body' . $post_id . '.max' => 'The comment must not have more than 150 characters.'
            ]
        );

        $this->comment->body = $request->input('comment_body' . $post_id); // Comment of the user
        $this->comment->user_id = Auth::user()->id; // owner of the comment
        $this->comment->post_id = $post_id; // what post were commented
        $this->comment->save();

        return back();
    }

    public function destroy($id)
    {
        $this->comment->destroy($id);

        return back();
    }
}
