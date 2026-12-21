<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    /**
     * Kept on the public storage disk (like other uploads) so it survives
     * redeploys; public/ is rebuilt from scratch on every deploy.
     */
    public const PATH = 'cv/michael-agbozo-cv.pdf';

    public function show()
    {
        $disk = Storage::disk('public');
        $exists = $disk->exists(self::PATH);
        $cv = [
            'exists' => $exists,
            'url' => url('/'.self::PATH),
            'size' => $exists ? $disk->size(self::PATH) : null,
            'updated_at' => $exists ? $disk->lastModified(self::PATH) : null,
        ];

        return view('dashboard.cv.show', compact('cv'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'cv' => 'required|file|mimes:pdf|max:10240',
        ]);

        $request->file('cv')->storeAs(dirname(self::PATH), basename(self::PATH), 'public');

        return back()->with('success', 'CV updated. The public download button now uses the new file.');
    }

    /** Public download at /cv/michael-agbozo-cv.pdf. */
    public function download()
    {
        $disk = Storage::disk('public');
        abort_unless($disk->exists(self::PATH), 404);

        return response()->file($disk->path(self::PATH), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="michael-agbozo-cv.pdf"',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
