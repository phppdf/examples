<?php

declare(strict_types=1);

use PhpPdf\Builder\PdfDocumentBuilder;
use PhpPdf\Markdown\MarkdownConverter;
use PhpPdf\Markdown\MarkdownConverterConfig;
use PhpPdf\Output\PdfMemoryOutput;
use PhpPdf\Serialization\PdfDocumentSerializer;

function generate(): void
{
    // Demonstrates mid-block pagination: a paragraph, heading, fenced code
    // block, or table that is taller than a full page is split across pages
    // instead of overflowing — bold/italic/code/link styling is preserved
    // across the split, and a split table repeats its header row on the
    // continuation page.
    $config = new MarkdownConverterConfig();
    $config->setPageWidth(350)->setPageHeight(220);
    $config->setMarginTop(30)->setMarginBottom(30)->setMarginLeft(30)->setMarginRight(30);

    $longParagraph = 'This paragraph is intentionally long enough that it cannot possibly '
        . 'fit on a single page at this tiny page size, so it must be split across '
        . 'two or more pages instead of overflowing past the bottom margin. Notice '
        . 'that **this bold phrase** and *this italic phrase* and a '
        . '[clickable link](https://example.com) keep their styling correctly no '
        . 'matter which page they end up landing on after the split. '
        . str_repeat('More filler text to force a second split. ', 6)
        . 'And the final sentence right here proves nothing was silently dropped along the way.';

    $tableRows = implode("\n", array_map(
        static fn (int $i): string => "| Row {$i} | Value {$i} |",
        range(1, 12),
    ));

    $markdown = <<<MD
    # A Long Paragraph

    {$longParagraph}

    ## A Long Table

    | Item | Detail |
    |---|---|
    {$tableRows}
    MD;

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
