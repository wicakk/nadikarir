<?php
namespace App\Support;

class Xlsx
{
    public static function buat(array $baris): string
    {
        $xml = '';
        foreach ($baris as $r) {
            $xml .= '<row>';
            foreach ($r as $v) $xml .= is_int($v) ? "<c><v>$v</v></c>"
                : '<c t="inlineStr"><is><t>'.htmlspecialchars((string) $v, ENT_XML1).'</t></is></c>';
            $xml .= '</row>';
        }
        $file = tempnam(sys_get_temp_dir(), 'xl');
        $z = new \ZipArchive;
        $z->open($file, \ZipArchive::OVERWRITE);
        $o = 'http://schemas.openxmlformats.org/';
        $ct = 'application/vnd.openxmlformats-officedocument.spreadsheetml.';
        $z->addFromString('[Content_Types].xml', "<Types xmlns=\"{$o}package/2006/content-types\"><Default Extension=\"rels\" ContentType=\"application/vnd.openxmlformats-package.relationships+xml\"/><Default Extension=\"xml\" ContentType=\"application/xml\"/><Override PartName=\"/xl/workbook.xml\" ContentType=\"{$ct}sheet.main+xml\"/><Override PartName=\"/xl/worksheets/sheet1.xml\" ContentType=\"{$ct}worksheet+xml\"/></Types>");
        $rel = fn ($type, $target) => "<Relationships xmlns=\"{$o}package/2006/relationships\"><Relationship Id=\"rId1\" Type=\"{$o}officeDocument/2006/relationships/$type\" Target=\"$target\"/></Relationships>";
        $z->addFromString('_rels/.rels', $rel('officeDocument', 'xl/workbook.xml'));
        $z->addFromString('xl/_rels/workbook.xml.rels', $rel('worksheet', 'worksheets/sheet1.xml'));
        $z->addFromString('xl/workbook.xml', "<workbook xmlns=\"{$o}spreadsheetml/2006/main\" xmlns:r=\"{$o}officeDocument/2006/relationships\"><sheets><sheet name=\"Data\" sheetId=\"1\" r:id=\"rId1\"/></sheets></workbook>");
        $z->addFromString('xl/worksheets/sheet1.xml', "<worksheet xmlns=\"{$o}spreadsheetml/2006/main\"><sheetData>$xml</sheetData></worksheet>");
        $z->close();
        return $file;
    }
}
