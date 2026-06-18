<?php

declare(strict_types=1);

use PhpPdf\Builder\PdfDocumentBuilder;
use PhpPdf\Markdown\MarkdownConverter;
use PhpPdf\Markdown\MarkdownConverterConfig;
use PhpPdf\Output\PdfMemoryOutput;
use PhpPdf\Serialization\PdfDocumentSerializer;

function generate(): void
{
    // Demonstrates nested lists (sub-lists indented under an item, to arbitrary
    // depth, ordered/unordered mixed freely) and nested blockquotes (a further
    // ">" level rendered as its own indented rule rather than being flattened
    // into the parent quote's text).
    $markdown = <<<'MD'
    # Nested Lists and Blockquotes

    ## Nested Lists

    - First item
      - Nested bullet one
      - Nested bullet two
        1. Deeply nested ordered item
        2. Another deeply nested item
    - Second item
    - Third item
      1. A nested ordered list under a bullet

    ## Nested Blockquotes

    > Top-level quote.
    >
    > > A nested quote inside it.
    >
    > Back to the top-level quote.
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
