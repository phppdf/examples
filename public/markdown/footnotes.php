<?php

declare(strict_types=1);

use PhpPdf\Builder\PdfDocumentBuilder;
use PhpPdf\Markdown\MarkdownConverter;
use PhpPdf\Markdown\MarkdownConverterConfig;
use PhpPdf\Output\PdfMemoryOutput;
use PhpPdf\Serialization\PdfDocumentSerializer;

function generate(): void
{
    // Demonstrates footnotes: [^label] inline references are replaced with a
    // "[N]" marker numbered by order of first reference (not definition order).
    // By default (FootnotePlacement::PerPage), each definition is rendered at
    // the bottom of whichever page first references it, below a short
    // separator rule — the conventional placement for printed documents. See
    // markdown/footnotes-document-end.php for the alternative: one combined
    // list appended to the very end of the document instead.
    $markdown = <<<'MD'
    # Footnotes

    This library renders Markdown straight to PDF[^direct], skipping the usual
    HTML round-trip[^html] entirely.

    Definitions can appear anywhere in the source — notice "html" is defined
    before "direct" below, but "direct" was referenced first above, so it gets
    footnote number 1.

    [^html]: Most converters parse Markdown to HTML, then HTML to PDF.
    [^direct]: Markdown is parsed directly into layout primitives instead.
    MD;

    $config = new MarkdownConverterConfig();

    $builder = new PdfDocumentBuilder();
    $builder->globalFont($config->getRegularFontName(), 'Helvetica')
        ->globalFont($config->getBoldFontName(), 'Helvetica-Bold')
        ->globalFont($config->getItalicFontName(), 'Helvetica-Oblique')
        ->globalFont($config->getBoldItalicFontName(), 'Helvetica-BoldOblique')
        ->globalFont($config->getCodeFontName(), 'Courier');

    MarkdownConverter::fromMarkdown($markdown, $config, $builder);

    $output = new PdfMemoryOutput();
    (new PdfDocumentSerializer($output))->writeDocument($builder->build());

    header('Content-Type: application/pdf');
    header('Content-Length: ' . $output->position());
    header('Content-Disposition: inline; filename="' . basename(__FILE__, '.php') . '.pdf"');
    echo $output->getContent();
}

(static function (): void {
    $autoloader = require __DIR__ . '/../../vendor/autoload.php';

    setupEnvironment($autoloader);
    generate();
})();
