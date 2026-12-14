<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVideoRequest;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Video as GlobalVideo;

class VideoController extends Controller
{
    public function store(StoreVideoRequest $request): JsonResponse
    {
        $video = GlobalVideo::create([
            'user_id'        => $request->user()->id,
            'title'          => $request->title,
            'description'    => $request->description,
            'video_path'     => $request->file('video')->store('videos', 'public'),
            'thumbnail_path' => $request->hasFile('thumbnail')
                ? $request->file('thumbnail')->store('thumbnails', 'public')
                : null,
            'published_at'   => now(),
        ]);

        // Next step: VideoPublished::dispatch($video);

        return response()->json($video, 201);
    }
}