<?php

namespace App\Http\Controllers;

use App\Contracts\BlogRepositoryInterface;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    protected $blogRepository;

    public function __construct(BlogRepositoryInterface $blogRepository)
    {
        $this->blogRepository = $blogRepository;
    }

    public function index()
    {

        $blogs = $this->blogRepository->index();
        return view('blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('blogs.create');
    }

    public function store(Request $request)
    {
        // validation 
        $validation = $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        $blog = $this->blogRepository->create($request->all());
        return redirect()->route('blogs.index')->with('success', 'Blog created successfully');
    }

    public function show($id)
    {
        $blog = $this->blogRepository->find($id);
        return view('blogs.show', compact('blog'));
    }

    public function edit($id)
    {
        $blog = $this->blogRepository->find($id);
        return view('blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = $this->blogRepository->update($id, $request->all());
        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully');
    }

    public function destroy($id)
    {
        $blog = $this->blogRepository->delete($id);
        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully');
    }
}
