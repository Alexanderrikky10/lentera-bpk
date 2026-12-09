<?php

namespace App\Http\Controllers;

use App\Http\Requests\News\NewsFilterRequest;
use App\Http\Requests\News\StoreNewsRequest;
use App\Http\Requests\News\UpdateNewsRequest;
use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsController extends Controller
{
    public function __construct(private readonly NewsService $newsService) {}

    /**
     * Tabel arsip berita: 20 baris per halaman, filter lewat query string.
     */
    public function index(NewsFilterRequest $request): View
    {
        $monitor = (bool) $request->route('monitor', false);
        $filters = $request->filters();

        return view('news.index', array_merge($this->newsService->options(), [
            'monitor' => $monitor,
            'news' => $this->newsService->paginate($filters),
            'filters' => $filters,
        ]));
    }

    /**
     * Daftar berita terhapus (soft delete) untuk dipulihkan atau dihapus permanen.
     */
    public function trash(NewsFilterRequest $request): View
    {
        $filters = $request->filters();

        return view('news.trash', [
            'news' => $this->newsService->trashedPaginate($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('news.create', $this->newsService->options());
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($conflict = $this->newsService->findByUrl((string) $data['url'])) {
            return $this->duplicateUrlResponse($conflict);
        }

        $this->newsService->create($data, (int) $request->user()->id);

        return redirect()
            ->route('news.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function show(News $news): View
    {
        $monitor = (bool) request()->route('monitor', false);
        $relations = ['media', 'category', 'issue'];

        if (! $monitor) {
            $relations[] = 'creator';
        }

        $news->load($relations);

        return view('news.show', ['monitor' => $monitor, 'news' => $news]);
    }

    public function edit(News $news): View
    {
        $news->load(['media', 'issue']);

        return view('news.edit', array_merge($this->newsService->options(), ['news' => $news]));
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();

        if ($conflict = $this->newsService->findByUrl((string) $data['url'], $news->id)) {
            return $this->duplicateUrlResponse($conflict);
        }

        $this->newsService->update($news, $data);

        return redirect()
            ->route('news.show', $news)
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->newsService->delete($news);

        return redirect()
            ->route('news.index')
            ->with('status', 'Berita dipindahkan ke daftar terhapus.');
    }

    /**
     * Pulihkan berita yang sebelumnya dihapus (soft delete).
     */
    public function restore(News $news): RedirectResponse
    {
        $this->newsService->restore($news);

        return redirect()
            ->route('news.show', $news)
            ->with('status', 'Berita berhasil dipulihkan.');
    }

    /**
     * Hapus permanen, khusus Superuser, hanya untuk berita yang sudah di-soft delete.
     */
    public function forceDestroy(News $news): RedirectResponse
    {
        abort_unless($news->trashed(), 404);

        $this->newsService->forceDelete($news);

        return redirect()
            ->route('news.trash')
            ->with('status', 'Berita dihapus permanen.');
    }

    /**
     * Ekspor CSV sesuai filter yang sedang aktif.
     */
    public function export(NewsFilterRequest $request): StreamedResponse
    {
        $filters = $request->filters();
        $filename = 'berita-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($filters): void {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Judul', 'Media', 'Kategori', 'Isu', 'Tanggal Publikasi', 'URL', 'Ringkasan']);

            foreach ($this->newsService->exportRows($filters) as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Tolak URL ganda dengan pesan jelas, dan tawarkan pemulihan bila bentrok
     * dengan berita yang sudah dihapus.
     */
    protected function duplicateUrlResponse(News $conflict): RedirectResponse
    {
        if ($conflict->trashed()) {
            return back()
                ->withInput()
                ->with('restorable_news_id', $conflict->id)
                ->withErrors([
                    'url' => "URL ini sama dengan berita terhapus \"{$conflict->title}\". Pulihkan berita tersebut atau gunakan URL lain.",
                ]);
        }

        return back()->withInput()->withErrors([
            'url' => "URL berita sudah terdaftar pada arsip: \"{$conflict->title}\".",
        ]);
    }
}
