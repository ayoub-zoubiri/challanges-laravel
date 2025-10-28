<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
           $employees = Post::all();
        return  $employees ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
             $post = new Post ;
        $post->title = $request->title;
        $post->content = $request->Content;
        $post->status = $request->status;
        
        $post->save();
         
        return $post;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
           $post = Post::findOrFail($id);
        return $post ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
           $post = Post::findOrFail($id);
        $post->update($request->only("title","Content","status"));
        return $post ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
           $post = Post::findOrFail($id);
        $post->delete();
        return $post ;
    }
}



