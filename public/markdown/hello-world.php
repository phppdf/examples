<?php

declare(strict_types=1);

use PhpPdf\Builder\PdfDocumentBuilder;
use PhpPdf\Color\Color;
use PhpPdf\Document\PdfDocumentInfo;
use PhpPdf\Markdown\MarkdownConverter;
use PhpPdf\Markdown\MarkdownConverterConfig;
use PhpPdf\Output\PdfMemoryOutput;
use PhpPdf\Serialization\PdfDocumentSerializer;

function generate(): void
{
    $markdown = <<<'MD'
    # Markdown to PDF — Feature Overview

    This document was generated directly from Markdown using
    `PhpPdf\Markdown\MarkdownConverter`. The converter parses Markdown straight
    into layout primitives — there is no intermediate HTML step — and returns a
    **PdfDocumentBuilder** instance that you can further customise before
    serialising.

    ## Inline styles

    Markdown supports **bold**, *italic*, ***bold italic***, and `inline code`,
    all mixed freely within a single paragraph.

    ## Lists

    Unordered lists:

    - Bullet item one — wraps correctly at the right margin
    - Bullet item two
    - Bullet item three

    Ordered lists:

    1. First step
    2. Second step
    3. Third step

    ## Blockquotes

    > A blockquote is rendered with a vertical rule and indented, italicised
    > text — both the rule colour and the indent are configurable.

    ## Fenced code blocks

    ```
    function hello(): string
    {
        return "world";
    }
    ```

    ## Horizontal rules

    A horizontal rule separates sections:

    ---

    Content continues after the rule.

    ## Tables

    GFM pipe tables support per-column alignment:

    | Item   | Qty | Price |
    |:-------|:---:|------:|
    | Widget |  3  |  9.99 |
    | Gadget |  1  | 19.50 |

    ## Further customisation

    Because `MarkdownConverter::fromMarkdown()` returns a plain
    **PdfDocumentBuilder**, you can still add metadata, encryption, outlines, or
    compression, prepend/append hand-crafted pages, or mix in HTML-converted
    content. For anything more involved — sharing a page with other content, or
    driving pagination yourself — drop down to `MarkdownFlow` and `MarkdownChunk`
    instead of `fromMarkdown()`.
    MD;

    // ── Build a custom config (optional) ────────────────────────────────────
    $config = new MarkdownConverterConfig();
    $config->setMarginTop(60.0);
    $config->setMarginBottom(60.0);
    $config->setBaseFontSize(11.0);
    $config->setLineHeightMultiplier(1.45);
    $config->setCodeBackgroundColor(Color::fromHex('#eef3f8'));
    $config->setQuoteRuleColor(Color::fromHex('#5b8def'));
    $config->setQuoteIndent(16.0);
    $config->setTablePadding(8.0);

    // ── Register the fonts the config's resource names refer to (the library
    // ── never does this for you — see MarkdownConverterConfig's class docblock).
    $builder = new PdfDocumentBuilder();
    $builder->globalFont($config->getRegularFontName(), 'Helvetica')
        ->globalFont($config->getBoldFontName(), 'Helvetica-Bold')
        ->globalFont($config->getItalicFontName(), 'Helvetica-Oblique')
        ->globalFont($config->getBoldItalicFontName(), 'Helvetica-BoldOblique')
        ->globalFont($config->getCodeFontName(), 'Courier');

    // ── Convert Markdown → PdfDocumentBuilder ───────────────────────────────────
    MarkdownConverter::fromMarkdown($markdown, $config, $builder);

    // ── (Optional) Attach metadata ───────────────────────────────────────────────
    $builder->info(
        (new PdfDocumentInfo())
            ->title('Markdown to PDF Example')
            ->author('PhpPdf')
            ->subject('Demonstrates MarkdownConverter'),
    );

    // ── Build and serialise ──────────────────────────────────────────────────────
    $document = $builder->build();

    $output = new PdfMemoryOutput();
    (new PdfDocumentSerializer($output))->writeDocument($document);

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
