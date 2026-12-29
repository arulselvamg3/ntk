<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\Leader;
use App\Models\Message;
use App\Models\Page;
use App\Models\Scheme;
use App\Models\Video;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'counts' => [
                'Schemes' => [Scheme::count(), 'admin.schemes.index'],
                'Explanation videos' => [Video::where('type', 'explanation')->count(), 'admin.videos.index'],
                'Speeches' => [Video::where('type', 'speech')->count(), 'admin.videos.index'],
                'Gallery photos' => [GalleryImage::count(), 'admin.gallery.index'],
                'CMS pages' => [Page::count(), 'admin.pages.index'],
                'Leaders' => [Leader::count(), 'admin.leaders.index'],
                'Verified cadres' => [\App\Models\Cadre::where('status', 'verified')->count(), 'admin.cadres.index'],
                'Cadres waiting' => [\App\Models\Cadre::where('status', 'pending')->count(), 'admin.cadres.index'],
                'Library resources' => [\App\Models\Resource::count(), 'admin.resources.index'],
                'Facts & articles' => [\App\Models\KbArticle::count(), 'admin.knowledge.index'],
                'New suggestions' => [\App\Models\Suggestion::where('status', 'new')->count(), 'admin.suggestions.index'],
            ],
            'unread' => Message::where('is_read', false)->count(),
            'messages' => Message::latest()->take(6)->get(),
        ]);
    }
}
