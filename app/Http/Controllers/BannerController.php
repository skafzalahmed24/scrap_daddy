<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $query = Banner::query();
        
        if ($request->has('search') && !empty($request->search)) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        $banners = $query->latest()->paginate(10);
        return response()->json($banners);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'cta_text' => 'nullable|string|max:40',
            'cta_link' => 'nullable|string|max:500',
            'status' => 'required|boolean',
            'type' => 'required|string|in:web,mobile',
            'uploads' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg,mp4,webm,ogg', 'max:20480', function ($attribute, $value, $fail) {
                $video = in_array(strtolower($value->getClientOriginalExtension()), ['mp4', 'webm', 'ogg'], true);
                if (!$video && $value->getSize() > 2 * 1024 * 1024) {
                    $fail('Images (JPG, PNG, SVG, GIF) must be 2 MB or smaller.');
                }
            }],
        ]);

        $data = $request->only(['title', 'short_description', 'cta_text', 'cta_link', 'status', 'type']);

        if ($request->hasFile('uploads')) {
            $file = $request->file('uploads');
            $extension = ($file->extension() ?: 'jpg');
            $filename = time() . '_' . Str::random(10) . '.' . $extension;
            
            $targetDir = public_path('uploads/banners');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            
            $targetPath = $targetDir . '/' . $filename;
            file_put_contents($targetPath, file_get_contents($file->getRealPath()));
            @chmod($targetPath, 0644);
            
            // shrink the picture so the next slide appears at once
            $data['uploads'] = \App\Services\BannerImage::optimize('uploads/banners/' . $filename);
        }

        $banner = Banner::create($data);

        return response()->json(['message' => 'Banner created successfully', 'banner' => $banner]);
    }

    public function show(string $id)
    {
        $banner = Banner::findOrFail($id);
        return response()->json($banner);
    }

    public function update(Request $request, string $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'cta_text' => 'nullable|string|max:40',
            'cta_link' => 'nullable|string|max:500',
            'status' => 'required|boolean',
            'type' => 'required|string|in:web,mobile',
            'uploads' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg,mp4,webm,ogg', 'max:20480', function ($attribute, $value, $fail) {
                $video = in_array(strtolower($value->getClientOriginalExtension()), ['mp4', 'webm', 'ogg'], true);
                if (!$video && $value->getSize() > 2 * 1024 * 1024) {
                    $fail('Images (JPG, PNG, SVG, GIF) must be 2 MB or smaller.');
                }
            }],
        ]);

        $data = $request->only(['title', 'short_description', 'cta_text', 'cta_link', 'status', 'type']);

        if ($request->hasFile('uploads')) {
            $file = $request->file('uploads');
            $extension = ($file->extension() ?: 'jpg');
            $filename = time() . '_' . Str::random(10) . '.' . $extension;
            
            $targetDir = public_path('uploads/banners');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            
            $targetPath = $targetDir . '/' . $filename;
            file_put_contents($targetPath, file_get_contents($file->getRealPath()));
            @chmod($targetPath, 0644);
            
            // Delete old file if exists
            if ($banner->uploads && file_exists(public_path($banner->uploads))) {
                @unlink(public_path($banner->uploads));
            }

            // shrink the picture so the next slide appears at once
            $data['uploads'] = \App\Services\BannerImage::optimize('uploads/banners/' . $filename);
        }

        $banner->update($data);

        return response()->json(['message' => 'Banner updated successfully', 'banner' => $banner]);
    }

    public function destroy(string $id)
    {
        $banner = Banner::findOrFail($id);
        
        if ($banner->uploads && file_exists(public_path($banner->uploads))) {
            @unlink(public_path($banner->uploads));
        }
        
        $banner->delete();

        return response()->json(['message' => 'Banner deleted successfully']);
    }

    public function toggleStatus(Request $request, string $id)
    {
        $banner = Banner::findOrFail($id);
        
        $request->validate([
            'status' => 'required|boolean'
        ]);

        $banner->update(['status' => $request->status]);

        return response()->json(['message' => 'Status updated successfully', 'banner' => $banner]);
    }
}
