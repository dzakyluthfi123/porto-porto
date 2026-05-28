<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Storage;

use App\Models\Profile;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Certificate;
use App\Models\User;

Route::get('/', function () {
    $profile = Profile::first();
    $user = User::first();
    return view('welcome', [
        'user' => $user,
        'profile' => $profile,
        'cv_exists' => $profile && $profile->cv_path && Storage::disk('public')->exists($profile->cv_path),
        'education' => Education::orderBy('sort')->get(),
        'experiences' => Experience::orderBy('sort')->get(),
        'projects' => Project::latest()->get(),
        'skills' => Skill::orderBy('sort')->get(),
        'certificates' => Certificate::orderBy('sort')->get(),
    ]);
});

Route::get('/project/{project}', function (Project $project) {
    $profile = Profile::first();
    return view('project-detail', [
        'project' => $project,
        'profile' => $profile,
        'app_url' => config('app.url'),
        'author_name' => $profile ? $profile->full_name : 'Elena Marsh',
    ]);
});

Route::get('/robots.txt', function () {
    $url = config('app.url');
    return response("User-agent: *\nAllow: /\n\nSitemap: {$url}/sitemap.xml", 200)
        ->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    $projects = Project::all();
    $profile = Profile::first();
    $now = now()->toAtomString();
    $url = config('app.url');

    $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
    $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Home page
    $sitemap .= "<url><loc>{$url}/</loc><lastmod>{$now}</lastmod><changefreq>daily</changefreq><priority>1.0</priority></url>";

    // Sections (Deep links)
    $sections = [
        'projects', 'skills', 'experience', 'education', 'certificates', 'contact'
    ];
    foreach ($sections as $section) {
        $sitemap .= "<url><loc>{$url}/#{$section}</loc><lastmod>{$now}</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url>";
    }

    // Projects
    foreach ($projects as $project) {
        $lastmod = $project->updated_at ? $project->updated_at->toAtomString() : $now;
        $sitemap .= "<url><loc>{$url}/project/{$project->slug}</loc><lastmod>{$lastmod}</lastmod><changefreq>weekly</changefreq><priority>0.8</priority></url>";
    }

    // CV Link
    if ($profile && $profile->cv_path && Storage::disk('public')->exists($profile->cv_path)) {
        $sitemap .= "<url><loc>{$url}/storage/{$profile->cv_path}</loc><lastmod>{$now}</lastmod><changefreq>monthly</changefreq><priority>0.7</priority></url>";
    }

    $sitemap .= '</urlset>';

    return response($sitemap, 200)
        ->header('Content-Type', 'application/xml');
});

Route::post('/translate', [\App\Http\Controllers\TranslationController::class, 'translate'])->name('translate');

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('switch.lang');
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
