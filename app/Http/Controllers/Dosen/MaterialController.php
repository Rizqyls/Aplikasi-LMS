<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Material;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MaterialController extends Controller
{
    public function store(Request $request, Classroom $classroom): RedirectResponse
    {
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $validated = $request->validate(
            [
                'title' => ['required', 'string', 'max:200'],
                'description' => ['nullable', 'string'],
                'source_type' => ['required', 'in:file,link'],
                'file' => ['required_if:source_type,file', 'nullable', 'file', 'mimes:pdf,ppt,pptx,doc,docx', 'max:20480'],
                'video_url' => ['required_if:source_type,link', 'nullable', 'url', 'max:255'],
            ],
            [
                'title.required' => 'Judul materi wajib diisi.',
                'file.required_if' => 'Berkas materi wajib dipilih.',
                'file.mimes' => 'Format berkas harus PDF, PPT, PPTX, DOC, atau DOCX.',
                'file.max' => 'Ukuran berkas melebihi batas maksimal 20 MB.',
                'video_url.required_if' => 'Tautan video wajib diisi.',
                'video_url.url' => 'Format tautan video tidak valid.',
            ]
        );

        $filePath = null;
        $fileType = 'link';
        $fileSize = null;

        if ($validated['source_type'] === 'file' && $request->hasFile('file')) {
            $uploaded = $request->file('file');
            $ext = strtolower($uploaded->getClientOriginalExtension());
            $filename = Str::uuid().'.'.$ext;
            $filePath = $uploaded->storeAs('materials', $filename);
            $fileType = $ext;
            $fileSize = $uploaded->getSize();
        } else {
            $filePath = trim((string) $validated['video_url']);
        }

        Material::create([
            'class_id' => $classroom->id,
            'title' => trim($validated['title']),
            'description' => ! empty($validated['description']) ? trim($validated['description']) : null,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'uploaded_at' => now(),
        ]);

        ActivityLogger::record($request, $request->user()->id, "Mengunggah materi '{$validated['title']}' ke {$classroom->class_code}");

        return back()->with('success', 'Materi pembelajaran berhasil dipublikasikan.');
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $classroom = $material->classroom;
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
        ]);

        $material->update([
            'title' => trim($validated['title']),
            'description' => ! empty($validated['description']) ? trim($validated['description']) : null,
        ]);

        return back()->with('success', 'Informasi materi berhasil diperbarui.');
    }

    public function destroy(Request $request, Material $material): RedirectResponse
    {
        $classroom = $material->classroom;
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        if (! $material->isExternalLink() && $material->file_path && Storage::exists($material->file_path)) {
            Storage::delete($material->file_path);
        }

        $title = $material->title;
        $material->delete();

        ActivityLogger::record($request, $request->user()->id, "Menghapus materi '{$title}' dari {$classroom->class_code}");

        return back()->with('success', 'Materi pembelajaran berhasil dihapus.');
    }
}
