<?php

namespace App\Http\Controllers;

use App\Models\AboutPage;
use App\Models\Owner;
use App\Models\TeamMember;

class AboutController extends Controller
{
    public function index()
    {
        $about = AboutPage::query()
            ->where('is_active', true)
            ->first();

        // fallback kalau belum ada data
        if (!$about) {
            $about = new AboutPage([
                'hero_title' => 'About Valdian Cake',
                'hero_subtitle' => 'Kenalan lebih dekat dengan owner dan tim kami.',
                'hero_images' => [],
                'is_active' => true,
            ]);
        }

        $owner = Owner::query()
            ->where('is_active', true)
            ->first();

        $teamMembers = TeamMember::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('public.about', compact('about', 'owner', 'teamMembers'));
    }
}
