<?php

declare(strict_types=1);

namespace App\Support;

use LynxCms\Core\Pages\Page;

/**
 * Pages every view of the site reads: the site settings (author, contact, footer) and the two
 * listing pages the navigation links to. Each is looked up once per request.
 */
final class Site
{
    public static function settings(): ?Page
    {
        return once(fn (): ?Page => lynx()->pages->findOne('template=site_settings'));
    }

    public static function work(): ?Page
    {
        return once(fn (): ?Page => lynx()->pages->findOne('template=projects'));
    }

    public static function journal(): ?Page
    {
        return once(fn (): ?Page => lynx()->pages->findOne('template=journal'));
    }

    public static function home(): ?Page
    {
        return once(fn (): ?Page => lynx()->pages->get('/'));
    }
}
