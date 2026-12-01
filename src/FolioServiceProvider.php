<?php

namespace ErnestDefoe\Folio;

use ErnestDefoe\Folio\Format\DocxFormat;
use ErnestDefoe\Folio\Format\FormatRegistry;
use ErnestDefoe\Folio\Format\MarkdownFormat;
use ErnestDefoe\Folio\Format\PdfFormat;
use Flarum\Foundation\AbstractServiceProvider;

class FolioServiceProvider extends AbstractServiceProvider
{
    public function register(): void
    {
        $this->container->singleton(FormatRegistry::class, function ($container) {
            return new FormatRegistry($container, $container->make('flarum.settings'), [
                PdfFormat::class,
                DocxFormat::class,
                MarkdownFormat::class,
            ]);
        });
    }
}
