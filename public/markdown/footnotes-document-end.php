<?php

declare(strict_types=1);

use PhpPdf\Builder\PdfDocumentBuilder;
use PhpPdf\Markdown\FootnotePlacement;
use PhpPdf\Markdown\MarkdownConverter;
use PhpPdf\Markdown\MarkdownConverterConfig;
use PhpPdf\Output\PdfMemoryOutput;
use PhpPdf\Serialization\PdfDocumentSerializer;

function generate(): void
{
    // The alternative to per-page footnotes (see markdown/footnotes.php, the
    // default): FootnotePlacement::DocumentEnd collects every referenced
    // definition into one ordered list, headed by getFootnotesHeading()
    // (configurable — useful for a non-English document), appended at the very
    // end of the document instead of at the bottom of each page.
    $markdown = <<<'MD'
    # Footnotes

    This library renders Markdown straight to PDF[^direct], skipping the usual
    HTML round-trip[^html] entirely.

    [^html]: Most converters parse Markdown to HTML, then HTML to PDF.
    [^direct]: Markdown is parsed directly into layout primitives instead.
    MD;

    $config = new MarkdownConverterConfig();
    $config->setFootnotePlacement(FootnotePlacement::DocumentEnd);
    $config->setFootnotesHeading('Notes');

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
