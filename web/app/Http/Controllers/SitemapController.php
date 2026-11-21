<?php

namespace App\Http\Controllers;

use App\Models\KontenBlok;
use App\Models\Unit;
use App\Support\KontenPublik;
use Illuminate\Http\Response;

/**
 * GET /sitemap.xml untuk mesin pencari: halaman publik dan 4 halaman tiap unit aktif
 * (+ Alumni bagi unit yang memilikinya). Langkah 2-3 PPDB dan dasbor tidak dimasukkan.
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $terakhir = KontenBlok::query()->max('updated_at');
        $tanggal = $terakhir ? date('Y-m-d', strtotime((string) $terakhir)) : now()->toDateString();

        $alamat = [
            [route('pembuka'), '1.0'],
            [route('beranda'), '0.9'],
            [route('sejarah'), '0.7'],
            [route('unit.index'), '0.9'],
            [route('ppdb.daftar'), '0.9'],
            [route('elearning'), '0.5'],
        ];

        KontenPublik::units()->where('aktif', true)->each(function (Unit $unit) use (&$alamat) {
            $alamat[] = [route('unit.home', $unit), '0.8'];
            foreach (['profil', 'informasi', 'ppdb'] as $halaman) {
                $alamat[] = [route("unit.{$halaman}", $unit), '0.7'];
            }
            if ($unit->punya_halaman_alumni) {
                $alamat[] = [route('unit.alumni', $unit), '0.5'];
            }
        });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($alamat as [$url, $prioritas]) {
            $xml .= '  <url><loc>'.e($url).'</loc><lastmod>'.$tanggal.'</lastmod><priority>'.$prioritas.'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
