<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create()
    {
        return view('create');
    }
    public function ourfilestore(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle File Upload
        $imageName = null;
        if (isset($request->image)) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        // post creation
        $post = new Post();
        $post->name = $request->name;
        $post->description = $request->description;
        $post->image = $imageName;
        $post->save();
        return redirect('/')->with('success', 'Item created successfully!');;
    }
    public function get()
    {
        $posts = Post::all();
        return view('index', compact('posts'));
    }
    public function index()
    {
        $items = Post::paginate(5);
        return view('welcome', compact('items'));
    }
    public function editData($id)
    {
        $post = Post::findOrFail($id);
        return view('edit', ['ourPost' => $post]);
    }
    public function updateData(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $post = Post::findOrFail($id);
        $post->name = $request->name;
        $post->description = $request->description;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $post->image = $imageName;
        }
        $post->save();
        flash()->success('Item updated successfully!');
        return redirect('/');
    }
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        if ($post) {
            $post->delete();
            return redirect('/')->with('success', 'Item deleted successfully!');
        } else {
            return redirect('/')->with('error', 'Item not found.');
        }
    }
}
