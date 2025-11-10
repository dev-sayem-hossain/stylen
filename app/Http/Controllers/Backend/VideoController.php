<?php

namespace App\Http\Controllers\Backend;

use App\Models\Video;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VideoController extends Controller
{
    function index($id = null)
    {
        $videos = Video::latest()->get();
        $editVideo = null;
        if ($id) {
            $editVideo = Video::findOrFail($id);
        }
        return view('backend.videos.index', compact('videos', 'editVideo'));
    }

    public function storeOrUpdate(Request $request, $id = null)
    {

        $request->validate([
            "title" => "nullable",
            "video" => "required|url"
        ]);

        $video = Video::findOrNew($id);
        $video->title = $request->title;
        $video->video = $request->video;
        if ($id) {
            $video->status = $request->status ?? false;
        }
        $video->save();
        $message = $id  ? 'Video information update successfully!' : 'Video information saved successfully!';
        return redirect(route('backend.videos.index'))->with('success',  $message);
    }

    function delete($id)
    {
        Video::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Review Deleted Successfully');
    }
}
