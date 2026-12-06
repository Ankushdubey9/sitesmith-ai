<?php
namespace App\Services;
class PdfTextExtractor {
    public function extract(string $absolutePath): string {
        if (!class_exists(\Smalot\PdfParser\Parser::class)) return 'PDF parser package is not installed.';
        try { $parser = new \Smalot\PdfParser\Parser(); return mb_substr($parser->parseFile($absolutePath)->getText(),0,30000); }
        catch (\Throwable $e) { return ''; }
    }
}
