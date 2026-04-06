<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

/**
 * Represents package support information.
 */
final class Support
{
    /** Email address for support. */
    public ?string $email = null;

    /** URL to the issue tracker. */
    public ?string $issues = null;

    /** URL to the forum. */
    public ?string $forum = null;

    /** URL to the wiki. */
    public ?string $wiki = null;

    /** IRC channel for support, as irc://server/channel. */
    public ?string $irc = null;

    /** URL to the support chat. */
    public ?string $chat = null;

    /** URL to browse or download the sources. */
    public ?string $source = null;

    /** URL to the documentation. */
    public ?string $docs = null;

    /** URL to the RSS feed. */
    public ?string $rss = null;

    /** URL to the vulnerability disclosure policy. */
    public ?string $security = null;
}
