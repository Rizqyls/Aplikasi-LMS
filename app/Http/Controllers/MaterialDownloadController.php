<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialDownloadController extends Controller
{
    public function download(Request $request, Material $material): StreamedResponse|RedirectResponse
    {
        $classroom = $material->classroom;
        abort_unless($classroom->canBeAccessedBy($request->user()), 403);

        if ($material->isExternalLink()) {
            return redirect()->away((string) $material->file_path);
        }

        if (! $material->file_path || ! Storage::exists($material->file_path)) {
            return back()->with('error', 'Berkas materi tidak ditemukan di server.');
        }

        $safeName = Str::slug($material->title).'.'.pathinfo($material->file_path, PATHINFO_EXTENSION);

        return Storage::download($material->file_path, $safeName);
    }
}
