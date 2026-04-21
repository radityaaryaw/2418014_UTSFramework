<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index() {
        $news = News::with('category','user')->where('user_id', Auth::id())->latest()->paginate(10);
        return view('news.index', compact('news'));
    }

    public function create() {
        $categories = Category::all();
        return view('news.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $imgPath = $this->ekstrakGambar($request->content);

        News::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'image' => $imgPath,
            'user_id' => Auth::id(),  //SEMENTARA KARENA AUTH BELUM ADA
            'category_id' => $request->category_id
        ]);

        return redirect()->route('news.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function uploadImage(Request $request)
    {
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('news_images', $filename, 'public');

            return response()->json([
                'url' => asset("storage/{$path}"),
                'filename' => $filename
            ]);
        }
        return response()->json(['error' => 'Gagal mengupload gambar'], 400);
    }

    private function ekstrakGambar($content){
        preg_match('/<img.+src=[\'"](?P<src>.+?)[\'"]/', $content, $image);
        if(!empty($image['src'])){
            return str_replace(asset('storage') . '/', '', $image['src']);
        }
        return null;
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        $categories = Category::all();
        return view('news.edit', compact('news', 'categories'));
    }

    public function update(Request $request, News $news)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required',
        'category_id' => 'required|exists:categories,id'
    ]);

    $imagePath = $this->ekstrakGambar($request->content);

    $news->update([
        'title' => $request->title,
        'slug' => Str::slug($request->title),
        'content' => $request->content,
        'image' => $imagePath,
        'category_id' => $request->category_id,
    ]);

    return redirect()->route('news.index')->with('success', 'Berita berhasil diperbarui');
}

    public function destroy(News $news) {
        $news->delete();
        return redirect()->route('news.index')->with('success', 'Berita berhasil dihapus');
    }
}
