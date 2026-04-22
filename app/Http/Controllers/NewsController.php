<?php

namespace App\Http\Controllers;
use app\Models\Beranda;
use App\Models\News;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    //get all news (READ)

    public function index()
    {
        $news = News::all();

        //api response
        return response()->json([
            'message' => 'News retrieved successfully',
            'data' => $news,
        ], 200);

        //web / tanpa api response
        return view('news.index', compact('news'));
    }

    //create news (CREATE)

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isi' => 'required|string',
            'category_id' => 'required',
        ]);

        $news = News::create($validated);

        return response()->json([
            'message' => 'News created successfully',
            'data' => $news,
        ], 201);
    }


    //get news by id (READ)
    public function show($id)
    {
        $news = News::findOrFail($id);
       return response()->json([
        'message' => 'News retrieved successfully',
        'data' => $news,
       ], 201);
    }

    //update news (UPDATE)

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isi' => 'required|string',
            'category_id' => 'required',
        ]);

        $news->update($validated);

        return response()->json([
            'message' => 'News updated successfully',
            'data' => $news,
        ], 200);
    }


    // delete news (DELETE)
    
    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        return response()->json([
            'message' => 'News deleted successfully',
        ], 200);
    }

}
