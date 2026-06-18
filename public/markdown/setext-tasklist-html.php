<?php

declare(strict_types=1);

use PhpPdf\Builder\PdfDocumentBuilder;
use PhpPdf\Markdown\MarkdownConverter;
use PhpPdf\Markdown\MarkdownConverterConfig;
use PhpPdf\Output\PdfMemoryOutput;
use PhpPdf\Serialization\PdfDocumentSerializer;

function generate(): void
{
    // Demonstrates three independent additions:
    //   - Setext headings: a line underlined with "=" (H1) or "-" (H2) instead
    //     of a leading "#".
    //   - GFM task-list checkboxes: "- [ ]" / "- [x]" render as "[ ]" / "[x]"
    //     in place of the normal bullet.
    //   - Raw HTML blocks are silently discarded instead of leaking literal
    //     markup into the PDF (this converter has no HTML renderer).
    $markdown = <<<'MD'
    Setext Heading Level 1
    =======================

    Setext Heading Level 2
    -----------------------

    This paragraph follows a Setext heading.

    <div class="this-is-discarded">
      <p>Raw HTML blocks are dropped entirely, not rendered as literal text.</p>
    </div>

    ## Task List

    - [x] Write the parser changes
    - [x] Write the layout engine changes
    - [ ] Ship it
      - [ ] Update the changelog
    - Not a task item, just a regular bullet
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
