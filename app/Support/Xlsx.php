<?php
namespace App\Support;

class Xlsx
{
    private const O = 'http://schemas.openxmlformats.org/';

    public static function buat(array $baris): string { return self::buatBanyak(['Data' => $baris]); }

    public static function buatBanyak(array $sheets): string
    {
        $ct = 'application/vnd.openxmlformats-officedocument.spreadsheetml.';
        $file = tempnam(sys_get_temp_dir(), 'xl');
        $z = new \ZipArchive;
        $z->open($file, \ZipArchive::OVERWRITE);
        $types = '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="'.$ct.'sheet.main+xml"/>';
        $rels = $daftar = '';
        $i = 0;
        foreach ($sheets as $nama => $baris) {
            $i++;
            $types .= '<Override PartName="/xl/worksheets/sheet'.$i.'.xml" ContentType="'.$ct.'worksheet+xml"/>';
            $rels .= '<Relationship Id="rId'.$i.'" Type="'.self::O.'officeDocument/2006/relationships/worksheet" Target="worksheets/sheet'.$i.'.xml"/>';
            $daftar .= '<sheet name="'.htmlspecialchars(mb_substr($nama, 0, 31), ENT_XML1).'" sheetId="'.$i.'" r:id="rId'.$i.'"/>';
            $z->addFromString("xl/worksheets/sheet$i.xml", '<worksheet xmlns="'.self::O.'spreadsheetml/2006/main"><sheetData>'.self::lembar($baris).'</sheetData></worksheet>');
        }
        $z->addFromString('[Content_Types].xml', '<Types xmlns="'.self::O.'package/2006/content-types">'.$types.'</Types>');
        $z->addFromString('_rels/.rels', '<Relationships xmlns="'.self::O.'package/2006/relationships"><Relationship Id="rId1" Type="'.self::O.'officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $z->addFromString('xl/_rels/workbook.xml.rels', '<Relationships xmlns="'.self::O.'package/2006/relationships">'.$rels.'</Relationships>');
        $z->addFromString('xl/workbook.xml', '<workbook xmlns="'.self::O.'spreadsheetml/2006/main" xmlns:r="'.self::O.'officeDocument/2006/relationships"><sheets>'.$daftar.'</sheets></workbook>');
        $z->close();
        return $file;
    }

    private static function lembar(array $baris): string
    {
        $xml = '';
        foreach ($baris as $r) {
            $xml .= '<row>';
            foreach ($r as $v) $xml .= is_int($v) || is_float($v) ? "<c><v>$v</v></c>" : '<c t="inlineStr"><is><t>'.htmlspecialchars((string) $v, ENT_XML1).'</t></is></c>';
            $xml .= '</row>';
        }
        return $xml;
    }

    /** Membaca semua sheet: [nama sheet => baris-baris (array nilai teks)] */
    public static function baca(string $path): array
    {
        $z = new \ZipArchive;
        if ($z->open($path) !== true) throw new \RuntimeException('bukan file xlsx yang valid');
        $total = 0;
        for ($i = 0; $i < $z->numFiles; $i++) $total += $z->statIndex($i)['size'];
        if ($total > 200 * 1024 * 1024) throw new \RuntimeException('isi file terlalu besar');
        $xml = function (string $n) use ($z) {
            $s = $z->getFromName($n);
            return $s === false ? null : simplexml_load_string($s, \SimpleXMLElement::class, LIBXML_NONET);
        };
        $x = fn ($d, $nama) => $d ? $d->xpath('//*[local-name()="'.$nama.'"]') : [];
        $ss = [];
        foreach ($x($xml('xl/sharedStrings.xml'), 'si') as $si) $ss[] = implode('', array_map('strval', $si->xpath('.//*[local-name()="t"]')));
        $target = [];
        foreach ($x($xml('xl/_rels/workbook.xml.rels'), 'Relationship') as $rel) {
            $t = ltrim((string) $rel['Target'], '/');
            $target[(string) $rel['Id']] = str_starts_with($t, 'xl/') ? $t : 'xl/'.$t;
        }
        $hasil = [];
        foreach ($x($xml('xl/workbook.xml'), 'sheet') as $sh) {
            $id = (string) $sh->attributes(self::O.'officeDocument/2006/relationships')['id'];
            $d = isset($target[$id]) ? $xml($target[$id]) : null;
            $rows = [];
            foreach ($x($d, 'row') as $row) {
                $r = []; $urut = 0;
                foreach ($row->xpath('*[local-name()="c"]') as $c) {
                    $idx = isset($c['r']) ? self::kolom((string) $c['r']) : $urut;
                    $urut = $idx + 1;
                    $tipe = (string) $c['t'];
                    $v = $tipe === 'inlineStr' ? implode('', array_map('strval', $c->xpath('.//*[local-name()="t"]')))
                        : ($tipe === 's' ? ($ss[(int) $c->xpath('*[local-name()="v"]')[0]] ?? '') : (string) ($c->xpath('*[local-name()="v"]')[0] ?? ''));
                    $r[$idx] = trim($v);
                }
                if (! $r || ! array_filter($r, fn ($v) => $v !== '')) continue;
                $max = max(array_keys($r));
                $rows[] = array_map(fn ($i) => $r[$i] ?? '', range(0, $max));
            }
            $hasil[(string) $sh['name']] = $rows;
        }
        $z->close();
        return $hasil;
    }

    private static function kolom(string $ref): int
    {
        preg_match('/^[A-Z]+/', $ref, $m);
        $n = 0;
        foreach (str_split($m[0] ?? 'A') as $c) $n = $n * 26 + ord($c) - 64;
        return $n - 1;
    }
}
