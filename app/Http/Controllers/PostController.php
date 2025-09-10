<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Events\PostPublished;

class PostController extends Controller
{
    public function create()
    {
        return view('create');  // Make sure this view file exists!
    }

    public function store(Request $request){
//        dd($request->all());
        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);
        // Notify admin
//        Mail::raw("A new post titled '{$post->title}' has been published.", function ($message) {
//            $message->to('admin@admin.com') // ✅ fixed typo: adimn → admin
//            ->subject('New Post Published');
//        });

// Notify all users
//        $users = User::all();
//
//        foreach ($users as $user) {
//            Mail::raw("Hey {$user->name}, a new blog post has been published!", function ($message) use ($user) {
//                $message->to($user->email) // ✅ use the actual variable here
//                ->subject('New Blog Post');
//            });
//        }
        postPublished::dispatch($post);



        return back();
}


}
