<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SeoPage;

class SeoPageController extends Controller
{
    // Danh sách các trang tĩnh
    public function index()
    {
        $pages = SeoPage::all();
        return view('admin.seos.index', compact('pages'));
    }

    // Form chỉnh sửa
    public function edit($id)
    {
        $page = SeoPage::findOrFail($id);
        return view('admin.seos.edit', compact('page'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $page = SeoPage::findOrFail($id);
        
        $data = $request->validate([
            'title_seo' => 'required|max:255',
            'desc_seo' => 'nullable',
            'keyword_seo' => 'nullable',
            'image_seo' => 'nullable|image' // Nếu có upload ảnh
        ]);

        // Xử lý upload ảnh (nếu có) - Code upload ảnh bạn biết rồi nhé
        if ($request->hasFile('image_seo')) {
            // ... code upload ...
        }

        $page->update($data);

        return redirect()->route('admin.seos.index')->with('success', 'Cập nhật SEO thành công');
    }
}