<?php

namespace App\Http\Controllers;

use App\Http\Requests\Lensa\LensaDocumentRequest;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use App\Services\LensaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LensaDocumentController extends Controller
{
    public function __construct(private readonly LensaService $lensaService) {}

    public function store(LensaDocumentRequest $request, LensaFolder $folder): RedirectResponse
    {
        $this->lensaService->createDocument(
            $folder,
            $request->validated(),
            $request->file('file'),
            (int) $request->user()->id,
        );

        return redirect()
            ->route('lensa.folders.show', $folder)
            ->with('status', 'Dokumentasi berhasil diunggah.');
    }

    public function edit(LensaDocument $document): View
    {
        $document->load(['folder', 'category']);

        return view('lensa.documents.edit', [
            'document' => $document,
            'categories' => $this->lensaService->categories(),
        ]);
    }

    public function update(LensaDocumentRequest $request, LensaDocument $document): RedirectResponse
    {
        $folder = $document->folder;

        $this->lensaService->updateDocument(
            $document,
            $request->validated(),
            $request->file('file'),
        );

        return redirect()
            ->route('lensa.folders.show', $folder)
            ->with('status', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(LensaDocument $document): RedirectResponse
    {
        $folder = $document->folder;

        $this->lensaService->deleteDocument($document);

        return redirect()
            ->route('lensa.folders.show', $folder)
            ->with('status', 'Dokumentasi berhasil dihapus.');
    }

    /**
     * Sajikan berkas privat hanya untuk pengguna berhak (mendukung Range video).
     */
    public function file(LensaDocument $document): BinaryFileResponse
    {
        $path = $this->lensaService->filePath($document);

        abort_if($path === null, 404, 'Berkas dokumentasi tidak ditemukan.');

        $fileName = str_replace(['"', "\r", "\n"], '', $document->file_name);

        return response()->file($path, [
            'Content-Type' => $document->mime_type,
            'Content-Disposition' => "inline; filename=\"dokumentasi\"; filename*=UTF-8''".rawurlencode($fileName),
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}
