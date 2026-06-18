<?php

declare(strict_types=1);

use PhpPdf\Builder\PdfDocumentBuilder;
use PhpPdf\Markdown\MarkdownConverter;
use PhpPdf\Markdown\MarkdownConverterConfig;
use PhpPdf\Output\PdfMemoryOutput;
use PhpPdf\Serialization\PdfDocumentSerializer;

function generate(): void
{
    // Demonstrates real clickable hyperlinks and a real embedded image:
    //   - [text](url) becomes a clickable PdfPageBuilder::addUriLink() rectangle
    //     drawn over the rendered link text (works inside paragraphs, headings,
    //     list items, and blockquotes; not inside table cells).
    //   - A standalone ![alt](src) — alone on its own paragraph — is embedded as
    //     a real image XObject, scaled to the full content width. $src must be
    //     a local file path; remote URLs are not fetched.
    //
    // Mixing an image inline with other text (e.g. "See ![icon](i.png) here")
    // still falls back to alt-text-only, since RichTextBox can't flow text
    // around a raster image.

    // Generate a small placeholder PNG in the system temp directory so the
    // example is runnable standalone without shipping a binary asset.
    $imagePath = tempnam(sys_get_temp_dir(), 'phppdf-md-logo') . '.png';
    $gd = imagecreatetruecolor(300, 120);
    imagefill($gd, 0, 0, imagecolorallocate($gd, 0x5b, 0x8d, 0xef));
    imagestring($gd, 5, 90, 50, 'phppdf', imagecolorallocate($gd, 0xff, 0xff, 0xff));
    imagepng($gd, $imagePath);
    imagedestroy($gd);

    $markdown = <<<MD
    # Hyperlinks and Images

    Read more about this project on [GitHub](https://github.com/phppdf/markdown-converter)
    or visit the [documentation site](https://phppdf.github.io) for full API
    coverage.

    ## Embedded Image

    ![phppdf logo]({$imagePath})

    ## Links Inside Other Blocks

    - A bullet item with a [link](https://example.com/bullet) inside it
    - Another item

    > A blockquote citing [its source](https://example.com/source) inline.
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

    unlink($imagePath);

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
