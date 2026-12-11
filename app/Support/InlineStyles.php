<?php

namespace App\Support;

use Illuminate\Foundation\ViteException;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\HtmlString;

/**
 * Puts a built stylesheet straight into the page instead of linking to it.
 *
 * A separate CSS file can be blocked by ad blockers, security apps or network
 * filters, or briefly missing while a redeploy swaps containers, which leaves
 * the page as unstyled text. Inlined, the design always arrives with the HTML.
 * While the Vite dev server is running, the normal link is used so hot reload
 * keeps working.
 */
class InlineStyles
{
    public static function tag(string $entry): HtmlString
    {
        if (Vite::isRunningHot()) {
            return Vite::__invoke([$entry]);
        }

        try {
            return new HtmlString('<style>'.Vite::content($entry).'</style>');
        } catch (ViteException) {
            // Never break a page over styling: fall back to the normal link.
            return Vite::__invoke([$entry]);
        }
    }
}
