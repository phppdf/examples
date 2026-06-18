<?php

declare(strict_types=1);

use PhpPdf\Builder\PdfDocumentBuilder;
use PhpPdf\Markdown\MarkdownConverter;
use PhpPdf\Markdown\MarkdownConverterConfig;
use PhpPdf\Output\PdfMemoryOutput;
use PhpPdf\Serialization\PdfDocumentSerializer;

function generate(): void
{
    // Demonstrates nested emphasis: italic inside bold and bold inside italic
    // each render with combined (bold+italic) styling for the nested portion,
    // instead of the inner markers showing up as literal asterisks/underscores.
    $markdown = <<<'MD'
    # Nested Emphasis

    This sentence has **bold text with *italic nested inside* it**.

    This one has _italic text with **bold nested inside** it_.

    Inline `code **stays** plain` even inside emphasis markers around it: **bold `code` text**.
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
