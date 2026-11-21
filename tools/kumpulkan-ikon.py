r"""
Mengumpulkan semua nama ikon Material Symbols yang dipakai website (view Blade dan data JSON),
lalu menulis daftarnya ke web/public/fonts/ikon.txt. Jalankan sebelum subset-ikon.py setiap kali
menambah ikon baru, dari folder proyek:

    python tools/kumpulkan-ikon.py C:\Users\NAMA\Downloads\material-symbols-lengkap.woff2

Font lengkap dipakai untuk membuang kata yang bukan nama ikon.
"""
import json, pathlib, re, sys

from fontTools.ttLib import TTFont

akar = pathlib.Path(__file__).resolve().parent.parent / "web"
ikon = set(l.strip() for l in open(akar / "public/fonts/ikon.txt") if l.strip())

pola_span = re.compile(r'material-symbols-outlined[^"]*"[^>]*>\s*([a-z0-9_]+)\s*<')
pola_kutip = re.compile(r"'([a-z][a-z0-9_]+)'")
for berkas in [*akar.glob("resources/views/**/*.blade.php"), *akar.glob("config/*.php")]:
    teks = berkas.read_text(encoding="utf-8")
    ikon.update(pola_span.findall(teks))
    # Nilai ikon yang ditulis sebagai string PHP, misalnya 'ikon' => 'child_care' atau ?? 'school'.
    for baris in teks.splitlines():
        if "ikon" in baris or "material-symbols" in baris:
            ikon.update(k for k in pola_kutip.findall(baris) if "_" in k or len(k) > 3)

def jelajah(nilai, kunci=""):
    if isinstance(nilai, dict):
        for k, v in nilai.items():
            jelajah(v, k)
    elif isinstance(nilai, list):
        for v in nilai:
            jelajah(v, kunci)
    elif isinstance(nilai, str) and "ikon" in kunci and re.fullmatch(r"[a-z0-9_]+", nilai):
        ikon.add(nilai)

for berkas in akar.glob("database/data/**/*.json"):
    jelajah(json.loads(berkas.read_text(encoding="utf-8")))

font = TTFont(sys.argv[1])
rev = {g: chr(c) for c, g in font.getBestCmap().items()}
nama_ikon = set()
for lookup in font["GSUB"].table.LookupList.Lookup:
    for st in lookup.SubTable:
        if st.LookupType == 7:
            st = st.ExtSubTable
        if getattr(st, "LookupType", None) != 4:
            continue
        for awal, daftar in st.ligatures.items():
            for lig in daftar:
                try:
                    nama_ikon.add(rev[awal] + "".join(rev[c] for c in lig.Component))
                except KeyError:
                    pass
ikon &= nama_ikon

(akar / "public/fonts/ikon.txt").write_text("\n".join(sorted(ikon)) + "\n", encoding="utf-8")
print(len(ikon), "ikon")
