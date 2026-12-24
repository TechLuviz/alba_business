<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeContentSection;
use App\Support\HtmlSanitizer;
use App\Support\RichText;
use Illuminate\Http\Request;

/** Page Settings > Home Page > Content Section (shown after the Insights section): text only. */
class HomeContentController extends Controller
{
    public function edit(string $page = 'home')
    {
        return view('admin.home-content.edit', ['section' => HomeContentSection::current($page), 'page' => $page]);
    }

    public function update(Request $request, string $page = 'home')
    {
        $data = $request->validate([
            'content' => RichText::rule(true),
        ], [], ['content' => 'content']);

        $data['content'] = HtmlSanitizer::clean($data['content']);
        $data['is_active'] = $request->boolean('is_active');

        HomeContentSection::current($page)->fill($data)->save();

        return back()->with('success', 'Content section saved.');
    }
}
