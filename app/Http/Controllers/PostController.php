<?php

namespace App\Http\Controllers;

use App\Models\post;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\PostRequest;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\VarDumper\Caster\RedisCaster;

use function Ramsey\Uuid\v1;

class PostController extends Controller
{
    
    public function index($id)
    {
        $user = User::findOrFail($id);
        $posts = Post::where('user_id',$id)->get();
        return view('posts.index',compact('posts','user'));
    }

    
    public function create($id)
    {
        $user = User::findOrFail($id);
        return view('posts.create',compact('user'));
    }

    
    public function store(PostRequest $request)
    {
        $validated =  $request->validated();
        Post::create($validated);
        return redirect()->route('dashboard')->with('success','Post Added Successfully');
    }

    
    public function show(post $post)
    {
        //
    }

    
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $users= User::all();
        return view ('posts.edit',compact('post','users'));
    }

    
    public function update(PostRequest $request,$id)
    {
        $validated = $request->validated();
        $post = Post::findOrFail($id);
        Gate::authorize('update',$post);
        $post->update($validated);
        return redirect()->route('dashboard')->with('success','Post Updated Successfully');
        
    }

    
    public function destroy($id)
    {
        
        $post = Post::findOrFail($id);
        Gate::authorize('delete',arguments: $post);
        $post->delete();
        return redirect()->route('dashboard')->with('success','Post Deleted Successfully');
        
    }
}
