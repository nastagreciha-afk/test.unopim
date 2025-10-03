<?php

namespace Extra\YouTubeVideo\Http\Controllers;

use Extra\YouTubeVideo\DataGrids\VideoDataGrid;
use Extra\YouTubeVideo\Models\YouTubeVideo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Webkul\Admin\Http\Controllers\Controller;

class VideoController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            return app(VideoDataGrid::class)->toJson();
        }

        return view('youtube-gallery::index');
    }

    public function create()
    {
        return view('youtube-gallery::create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'url'  => 'required|url',
        ]);

        YouTubeVideo::create($data);

        session()->flash('success', 'Video added successfully!');

        return redirect()->route('admin.youtube.index');
    }

    public function destroy(int $id): void
    {
        $video = YouTubeVideo::findOrFail($id);
        $video->delete();

        session()->flash('success', 'Video was deleted!');
    }
}
