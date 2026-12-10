<?php

namespace App\Http\Controllers;

use App\Http\Requests\Lensa\LensaFolderRequest;
use App\Models\LensaFolder;
use App\Services\LensaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LensaFolderController extends Controller
{
    public function __construct(private readonly LensaService $lensaService) {}

    public function create(int $year, int $month): View
    {
        $this->lensaService->guardPeriod($year, $month);

        return view('lensa.folders.create', [
            'year' => $year,
            'month' => $month,
            'monthLabel' => LensaFolder::MONTHS[$month],
        ]);
    }

    public function store(LensaFolderRequest $request, int $year, int $month): RedirectResponse
    {
        $this->lensaService->guardPeriod($year, $month);

        $folder = $this->lensaService->createFolder(
            $request->validated(),
            $year,
            $month,
            (int) $request->user()->id,
        );

        return redirect()
            ->route('lensa.folders.show', $folder)
            ->with('status', 'Folder berhasil dibuat.');
    }

    public function show(Request $request, LensaFolder $folder): View
    {
        $folder->load('creator')->loadCount('documents');
        $monitor = (bool) $request->route('monitor', false);

        return view('lensa.folders.show', [
            'monitor' => $monitor,
            'folder' => $folder,
            'documents' => $this->lensaService->paginateDocuments($folder),
            'categories' => $monitor ? collect() : $this->lensaService->categories(),
        ]);
    }

    public function edit(LensaFolder $folder): View
    {
        return view('lensa.folders.edit', ['folder' => $folder]);
    }

    public function update(LensaFolderRequest $request, LensaFolder $folder): RedirectResponse
    {
        $this->lensaService->updateFolder($folder, $request->validated());

        return redirect()
            ->route('lensa.folders.show', $folder)
            ->with('status', 'Folder berhasil diperbarui.');
    }

    public function destroy(LensaFolder $folder): RedirectResponse
    {
        $period = ['year' => $folder->year, 'month' => $folder->month];

        $this->lensaService->deleteFolder($folder);

        return redirect()
            ->route('lensa.month', $period)
            ->with('status', 'Folder berhasil dihapus.');
    }
}
