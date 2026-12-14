<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Issue;
use App\Models\Media;
use App\Models\News;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use RuntimeException;
use ZipArchive;

/**
 * Menyusun arsip berita menjadi dokumen Word (.docx) yang siap cetak di kertas A4.
 *
 * Dokumen dibangun sebagai OOXML (zip berisi XML) tanpa pustaka tambahan, sehingga
 * ukuran halaman, margin, tabel, dan footer halaman terkunci pada A4.
 */
class NewsWordExportService
{
    /**
     * A4 portrait: 21 x 29,7 cm dalam twip (1 cm = 567 twip).
     */
    protected const PAGE_WIDTH = 11906;

    protected const PAGE_HEIGHT = 16838;

    /**
     * Margin 2 cm di keempat sisi; lebar isi = 11906 - 2 x 1134 = 9638 twip (17 cm).
     */
    protected const MARGIN = 1134;

    protected const CONTENT_WIDTH = 9638;

    /**
     * Lebar kolom tabel (twip): No, Tanggal, Judul, Media, Kategori, Isu.
     */
    protected const COLUMN_WIDTHS = [454, 1134, 3514, 1588, 1474, 1474];

    public function __construct(private readonly NewsService $newsService) {}

    /**
     * Bangun dokumen Word sesuai filter aktif.
     *
     * @param  array<string, mixed>  $filters
     */
    public function build(array $filters): string
    {
        $news = $this->newsService->filteredQuery($filters)->get();
        $printedAt = now();

        return $this->package([
            '[Content_Types].xml' => $this->contentTypesXml(),
            '_rels/.rels' => $this->packageRelsXml(),
            'docProps/core.xml' => $this->coreXml($printedAt),
            'docProps/app.xml' => $this->appXml(),
            'word/document.xml' => $this->documentXml($news, $filters, $printedAt),
            'word/styles.xml' => $this->stylesXml(),
            'word/footer1.xml' => $this->footerXml(),
            'word/_rels/document.xml.rels' => $this->documentRelsXml($news),
        ]);
    }

    /**
     * Bungkus seluruh bagian XML menjadi satu berkas .docx.
     *
     * @param  array<string, string>  $parts
     */
    protected function package(array $parts): string
    {
        $path = tempnam(sys_get_temp_dir(), 'lentera-docx-');

        if ($path === false) {
            throw new RuntimeException('Gagal menyiapkan berkas sementara untuk dokumen Word.');
        }

        try {
            $zip = new ZipArchive;

            if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Gagal membuat arsip dokumen Word.');
            }

            foreach ($parts as $name => $contents) {
                $zip->addFromString($name, $contents);
            }

            $zip->close();

            $binary = file_get_contents($path);

            if ($binary === false) {
                throw new RuntimeException('Gagal membaca dokumen Word yang sudah dibuat.');
            }

            return $binary;
        } finally {
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    /**
     * Isi utama word/document.xml.
     *
     * @param  Collection<int, News>  $news
     * @param  array<string, mixed>  $filters
     */
    protected function documentXml(Collection $news, array $filters, CarbonInterface $printedAt): string
    {
        $body = $this->headingXml($news, $filters, $printedAt);

        if ($news->isEmpty()) {
            $body .= $this->paragraphXml($this->runXml('Belum ada berita yang sesuai filter.', 20, false, '5B5A59'));
        } else {
            $body .= $this->tableXml($news);
        }

        $body .= '<w:p><w:pPr><w:spacing w:before="0" w:after="0" w:line="240" w:lineRule="auto"/></w:pPr></w:p>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"'
            .' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<w:body>'.$body
            .'<w:sectPr>'
            .'<w:footerReference w:type="default" r:id="rId2"/>'
            .'<w:pgSz w:w="'.self::PAGE_WIDTH.'" w:h="'.self::PAGE_HEIGHT.'"/>'
            .'<w:pgMar w:top="'.self::MARGIN.'" w:right="'.self::MARGIN.'" w:bottom="'.self::MARGIN.'"'
            .' w:left="'.self::MARGIN.'" w:header="708" w:footer="708" w:gutter="0"/>'
            .'<w:cols w:space="708"/>'
            .'<w:docGrid w:linePitch="360"/>'
            .'</w:sectPr>'
            .'</w:body></w:document>';
    }

    /**
     * Kop laporan: identitas instansi, judul, periode, filter aktif, dan waktu cetak.
     *
     * @param  Collection<int, News>  $news
     * @param  array<string, mixed>  $filters
     */
    protected function headingXml(Collection $news, array $filters, CarbonInterface $printedAt): string
    {
        $xml = $this->paragraphXml($this->runXml('BPK RI PERWAKILAN PROVINSI KALIMANTAN BARAT', 18, true, '5B5A59'), 'left', 20);
        $xml .= $this->paragraphXml($this->runXml('Arsip Pemberitaan', 36, true, '004AAD'), 'left', 20);
        $xml .= $this->paragraphXml(
            $this->runXml('Monitoring Berita — LENTERA · Lensa Tren dan Analisis Pemberitaan', 18, false, '788B88'),
            'left',
            240,
        );

        $xml .= $this->paragraphXml(
            $this->runXml('Periode: ', 18, true, '5B5A59').$this->runXml($this->periodLabel($filters), 18, false, '151515'),
            'left',
            60,
        );
        $xml .= $this->paragraphXml(
            $this->runXml('Filter: ', 18, true, '5B5A59').$this->runXml($this->filterLabel($filters), 18, false, '151515'),
            'left',
            60,
        );
        $xml .= $this->paragraphXml(
            $this->runXml('Jumlah berita: ', 18, true, '5B5A59')
            .$this->runXml($this->formatNumber($news->count()).' berita', 18, false, '151515')
            .$this->runXml('  ·  Dicetak: ', 18, true, '5B5A59')
            .$this->runXml($printedAt->translatedFormat('d F Y, H:i'), 18, false, '151515'),
            'left',
            240,
            'D5DCE6',
        );

        return $xml;
    }

    /**
     * Keterangan periode cetak dari filter tanggal.
     *
     * @param  array<string, mixed>  $filters
     */
    protected function periodLabel(array $filters): string
    {
        $from = filled($filters['date_from'] ?? null)
            ? Carbon::parse((string) $filters['date_from'])->translatedFormat('d F Y')
            : null;
        $to = filled($filters['date_to'] ?? null)
            ? Carbon::parse((string) $filters['date_to'])->translatedFormat('d F Y')
            : null;

        if ($from !== null && $to !== null) {
            return $from.' – '.$to;
        }

        if ($from !== null) {
            return 'sejak '.$from;
        }

        if ($to !== null) {
            return 'sampai '.$to;
        }

        return 'semua tanggal';
    }

    /**
     * Ringkasan filter aktif yang dipakai saat mengunduh.
     *
     * @param  array<string, mixed>  $filters
     */
    protected function filterLabel(array $filters): string
    {
        $parts = [];

        if (filled($filters['q'] ?? null)) {
            $parts[] = 'Pencarian "'.trim((string) $filters['q']).'"';
        }

        if (filled($filters['media_id'] ?? null)) {
            $parts[] = 'Media: '.(Media::find($filters['media_id'])?->name ?? '—');
        }

        if (filled($filters['category_id'] ?? null)) {
            $parts[] = 'Kategori: '.(Category::find($filters['category_id'])?->name ?? '—');
        }

        if (filled($filters['issue_id'] ?? null)) {
            $parts[] = 'Isu: '.(Issue::find($filters['issue_id'])?->name ?? '—');
        }

        return $parts === [] ? 'semua media, semua kategori, semua isu' : implode(' · ', $parts);
    }

    /**
     * Tabel utama: header berulang tiap halaman, satu baris data + satu baris ringkasan per berita.
     *
     * @param  Collection<int, News>  $news
     */
    protected function tableXml(Collection $news): string
    {
        $grid = implode('', array_map(
            fn (int $width) => '<w:gridCol w:w="'.$width.'"/>',
            self::COLUMN_WIDTHS,
        ));

        return '<w:tbl>'
            .'<w:tblPr>'
            .'<w:tblW w:w="'.self::CONTENT_WIDTH.'" w:type="dxa"/>'
            .'<w:jc w:val="center"/>'
            .'<w:tblBorders>'.$this->tableBordersXml().'</w:tblBorders>'
            .'<w:tblLayout w:type="fixed"/>'
            .'<w:tblCellMar>'
            .'<w:top w:w="80" w:type="dxa"/><w:left w:w="113" w:type="dxa"/>'
            .'<w:bottom w:w="80" w:type="dxa"/><w:right w:w="113" w:type="dxa"/>'
            .'</w:tblCellMar>'
            .'<w:tblLook w:val="04A0" w:firstRow="1" w:lastRow="0" w:firstColumn="0"'
            .' w:lastColumn="0" w:noHBand="0" w:noVBand="1"/>'
            .'</w:tblPr>'
            .'<w:tblGrid>'.$grid.'</w:tblGrid>'
            .$this->tableHeaderRowXml()
            .$this->newsRowsXml($news)
            .'</w:tbl>';
    }

    protected function tableBordersXml(): string
    {
        $xml = '';

        foreach (['top', 'left', 'bottom', 'right', 'insideH', 'insideV'] as $edge) {
            $xml .= '<w:'.$edge.' w:val="single" w:sz="4" w:space="0" w:color="D5DCE6"/>';
        }

        return $xml;
    }

    protected function tableHeaderRowXml(): string
    {
        $columns = [
            ['No', 'center'],
            ['Tanggal', 'center'],
            ['Judul dan Tautan', 'left'],
            ['Media', 'left'],
            ['Kategori', 'left'],
            ['Isu', 'left'],
        ];

        $cells = '';

        foreach ($columns as $index => [$label, $align]) {
            $cells .= $this->cellXml(
                [$this->paragraphXml($this->runXml($label, 18, true, 'FFFFFF'), $align)],
                self::COLUMN_WIDTHS[$index],
                '004AAD',
                'center',
            );
        }

        return '<w:tr><w:trPr><w:cantSplit/><w:tblHeader/></w:trPr>'.$cells.'</w:tr>';
    }

    /**
     * @param  Collection<int, News>  $news
     */
    protected function newsRowsXml(Collection $news): string
    {
        $links = $this->hyperlinkIds($news);
        $rows = '';
        $number = 0;

        foreach ($news as $item) {
            $number++;

            $judul = [$this->paragraphXml($this->runXml((string) $item->title, 20, true, '151515'), 'left', 40)];

            if (filled($item->url)) {
                $judul[] = $this->paragraphXml(
                    $this->hyperlinkXml((string) $item->url, $links[(string) $item->url] ?? null),
                    'left',
                );
            }

            $rows .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>'
                .$this->cellXml([$this->paragraphXml($this->runXml((string) $number, 18), 'center')], self::COLUMN_WIDTHS[0], null, 'center')
                .$this->cellXml([$this->paragraphXml($this->runXml($item->published_at?->format('d/m/Y') ?? '—', 18), 'center')], self::COLUMN_WIDTHS[1], null, 'center')
                .$this->cellXml($judul, self::COLUMN_WIDTHS[2])
                .$this->cellXml([$this->paragraphXml($this->runXml($item->media?->name ?? '—', 18))], self::COLUMN_WIDTHS[3])
                .$this->cellXml([$this->paragraphXml($this->runXml($item->category?->name ?? '—', 18))], self::COLUMN_WIDTHS[4])
                .$this->cellXml([$this->paragraphXml($this->runXml($item->issue?->name ?? '—', 18))], self::COLUMN_WIDTHS[5])
                .'</w:tr>';

            $ringkasan = $this->runXml('Ringkasan: ', 18, true, '5B5A59')
                .$this->runXml(filled($item->summary) ? (string) $item->summary : '—', 18, false, '333333');

            $rows .= '<w:tr>'
                .$this->cellXml([$this->paragraphXml($ringkasan)], self::CONTENT_WIDTH, 'F6F8FB', 'top', 6)
                .'</w:tr>';
        }

        return $rows;
    }

    /**
     * Petakan tiap URL unik ke id relasi hyperlink (rId3, rId4, ...).
     *
     * @param  Collection<int, News>  $news
     * @return array<string, string>
     */
    protected function hyperlinkIds(Collection $news): array
    {
        $ids = [];

        foreach ($news as $item) {
            $url = (string) $item->url;

            if (filled($url) && ! isset($ids[$url])) {
                $ids[$url] = 'rId'.(count($ids) + 3);
            }
        }

        return $ids;
    }

    /**
     * Tautan biru bergaris bawah; memakai relasi hyperlink bila tersedia.
     */
    protected function hyperlinkXml(string $url, ?string $relationshipId): string
    {
        if ($relationshipId === null) {
            return $this->runXml($url, 16, false, '0563C1', true);
        }

        return '<w:hyperlink r:id="'.$relationshipId.'" w:history="1">'
            .$this->runXml($url, 16, false, '0563C1', true)
            .'</w:hyperlink>';
    }

    /**
     * Relasi word/document.xml: styles (rId1), footer (rId2), dan hyperlink (rId3+).
     *
     * @param  Collection<int, News>  $news
     */
    protected function documentRelsXml(Collection $news): string
    {
        $xml = '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/>';

        foreach ($this->hyperlinkIds($news) as $url => $id) {
            $xml .= '<Relationship Id="'.$id.'"'
                .' Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/hyperlink"'
                .' Target="'.$this->escapeXml($url).'" TargetMode="External"/>';
        }

        return $xml.'</Relationships>';
    }

    protected function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
            .'<Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/>'
            .'<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            .'<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
            .'</Types>';
    }

    protected function packageRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            .'<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            .'</Relationships>';
    }

    protected function coreXml(CarbonInterface $printedAt): string
    {
        $timestamp = $printedAt->copy()->utc()->format('Y-m-d\TH:i:s\Z');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<cp:coreProperties'
            .' xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties"'
            .' xmlns:dc="http://purl.org/dc/elements/1.1/"'
            .' xmlns:dcterms="http://purl.org/dc/terms/"'
            .' xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            .'<dc:title>Arsip Pemberitaan — Monitoring Berita</dc:title>'
            .'<dc:creator>LENTERA</dc:creator>'
            .'<cp:lastModifiedBy>LENTERA</cp:lastModifiedBy>'
            .'<dcterms:created xsi:type="dcterms:W3CDTF">'.$timestamp.'</dcterms:created>'
            .'<dcterms:modified xsi:type="dcterms:W3CDTF">'.$timestamp.'</dcterms:modified>'
            .'</cp:coreProperties>';
    }

    protected function appXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties">'
            .'<Application>LENTERA</Application>'
            .'</Properties>';
    }

    /**
     * Gaya bawaan: Arial 10 pt dengan bahasa Indonesia.
     */
    protected function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:docDefaults>'
            .'<w:rPrDefault><w:rPr>'
            .'<w:rFonts w:ascii="Arial" w:hAnsi="Arial" w:eastAsia="Arial" w:cs="Arial"/>'
            .'<w:sz w:val="20"/><w:szCs w:val="20"/>'
            .'<w:lang w:val="id-ID" w:eastAsia="id-ID" w:bidi="ar-SA"/>'
            .'</w:rPr></w:rPrDefault>'
            .'<w:pPrDefault><w:pPr>'
            .'<w:spacing w:before="0" w:after="80" w:line="264" w:lineRule="auto"/>'
            .'</w:pPr></w:pPrDefault>'
            .'</w:docDefaults>'
            .'<w:style w:type="paragraph" w:default="1" w:styleId="Normal">'
            .'<w:name w:val="Normal"/><w:qFormat/>'
            .'</w:style>'
            .'<w:style w:type="table" w:default="1" w:styleId="TableNormal">'
            .'<w:name w:val="Normal Table"/><w:uiPriority w:val="99"/><w:semiHidden/><w:unhideWhenUsed/>'
            .'<w:tblPr><w:tblInd w:w="0" w:type="dxa"/>'
            .'<w:tblCellMar><w:top w:w="0" w:type="dxa"/><w:left w:w="108" w:type="dxa"/>'
            .'<w:bottom w:w="0" w:type="dxa"/><w:right w:w="108" w:type="dxa"/></w:tblCellMar>'
            .'</w:tblPr>'
            .'</w:style>'
            .'</w:styles>';
    }

    /**
     * Footer A4: garis tipis di atas dan nomor halaman "Halaman X dari Y".
     */
    protected function footerXml(): string
    {
        $small = '<w:rPr><w:color w:val="788B88"/><w:sz w:val="16"/><w:szCs w:val="16"/></w:rPr>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:p><w:pPr>'
            .'<w:pBdr><w:top w:val="single" w:sz="4" w:space="4" w:color="D5DCE6"/></w:pBdr>'
            .'<w:spacing w:before="80" w:after="0" w:line="240" w:lineRule="auto"/>'
            .'<w:jc w:val="center"/>'
            .'</w:pPr>'
            .'<w:r>'.$small.'<w:t xml:space="preserve">LENTERA · Arsip Pemberitaan BPK RI Perwakilan Provinsi Kalimantan Barat · Halaman </w:t></w:r>'
            .'<w:fldSimple w:instr=" PAGE "><w:r>'.$small.'<w:t>1</w:t></w:r></w:fldSimple>'
            .'<w:r>'.$small.'<w:t xml:space="preserve"> dari </w:t></w:r>'
            .'<w:fldSimple w:instr=" NUMPAGES "><w:r>'.$small.'<w:t>1</w:t></w:r></w:fldSimple>'
            .'</w:p></w:ftr>';
    }

    /**
     * Satu w:r berisi teks; baris baru dipecah menjadi w:br.
     */
    protected function runXml(string $text, int $halfPoints = 20, bool $bold = false, ?string $color = null, bool $underline = false): string
    {
        $props = $bold ? '<w:b/>' : '';

        if ($color !== null) {
            $props .= '<w:color w:val="'.$color.'"/>';
        }

        $props .= '<w:sz w:val="'.$halfPoints.'"/><w:szCs w:val="'.$halfPoints.'"/>';

        if ($underline) {
            $props .= '<w:u w:val="single"/>';
        }

        return '<w:r><w:rPr>'.$props.'</w:rPr>'.$this->textXml($text).'</w:r>';
    }

    protected function textXml(string $text): string
    {
        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [$text];

        return implode('<w:br/>', array_map(
            fn (string $line) => '<w:t xml:space="preserve">'.$this->escapeXml($line).'</w:t>',
            $lines,
        ));
    }

    /**
     * Paragraf dengan spasi dan (opsional) garis bawah tipis sebagai pemisah.
     */
    protected function paragraphXml(string $runs, string $align = 'left', int $spaceAfter = 0, ?string $borderBottom = null): string
    {
        $props = '';

        if ($borderBottom !== null) {
            $props .= '<w:pBdr><w:bottom w:val="single" w:sz="6" w:space="4" w:color="'.$borderBottom.'"/></w:pBdr>';
        }

        $props .= '<w:spacing w:before="0" w:after="'.$spaceAfter.'" w:line="240" w:lineRule="auto"/>';

        if ($align !== 'left') {
            $props .= '<w:jc w:val="'.$align.'"/>';
        }

        return '<w:p><w:pPr>'.$props.'</w:pPr>'.$runs.'</w:p>';
    }

    /**
     * Sel tabel; gridSpan dipakai baris ringkasan yang membentang penuh.
     *
     * @param  array<int, string>  $paragraphs
     */
    protected function cellXml(array $paragraphs, int $width, ?string $shading = null, string $verticalAlign = 'top', ?int $gridSpan = null): string
    {
        $props = '<w:tcW w:w="'.$width.'" w:type="dxa"/>';

        if ($gridSpan !== null) {
            $props .= '<w:gridSpan w:val="'.$gridSpan.'"/>';
        }

        if ($shading !== null) {
            $props .= '<w:shd w:val="clear" w:color="auto" w:fill="'.$shading.'"/>';
        }

        $props .= '<w:vAlign w:val="'.$verticalAlign.'"/>';

        return '<w:tc><w:tcPr>'.$props.'</w:tcPr>'.implode('', $paragraphs).'</w:tc>';
    }

    protected function formatNumber(int $value): string
    {
        return number_format($value, 0, ',', '.');
    }

    /**
     * Escape teks agar aman di dalam XML dan buang karakter kontrol yang tidak sah.
     */
    protected function escapeXml(string $value): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $value) ?? '';

        return htmlspecialchars($clean, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
