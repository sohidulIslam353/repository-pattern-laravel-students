<?php

namespace App\Repositories;

use App\Contracts\BlogRepositoryInterface;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogRepository implements BlogRepositoryInterface
{
    public function index()
    {
        $blogs = Blog::all();
        return $blogs;
    }

    public function find($id)
    {
        $blog = Blog::find($id);
        return $blog;
    }

    public function create(array $data)
    {
        // $data['slug'] = Str::slug($data['title']);
        // $blog = Blog::create($data);
        // return $blog;

        $blog = new Blog();
        $blog->title = $data['title'];
        $blog->slug = Str::slug($data['title']);
        $blog->description = $data['description'];
        $blog->save();
        return $blog;
    }

    public function update($id, array $data)
    {
        $blog = Blog::find($id);
        $blog->title = $data['title'];
        $blog->slug = Str::slug($data['title']);
        $blog->description = $data['description'];
        $blog->save();
        return $blog;
    }

    public function delete($id)
    {
        $blog = Blog::find($id);
        $blog->delete();
        return $blog;
    }
}
