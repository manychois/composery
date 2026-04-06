<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema;

use JsonSerializable;
use Override;

/**
 * Represents package support information.
 */
final class Support implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->email = JsonParser::optionalString($json['email'] ?? null);
        $self->issues = JsonParser::optionalString($json['issues'] ?? null);
        $self->forum = JsonParser::optionalString($json['forum'] ?? null);
        $self->wiki = JsonParser::optionalString($json['wiki'] ?? null);
        $self->irc = JsonParser::optionalString($json['irc'] ?? null);
        $self->chat = JsonParser::optionalString($json['chat'] ?? null);
        $self->source = JsonParser::optionalString($json['source'] ?? null);
        $self->docs = JsonParser::optionalString($json['docs'] ?? null);
        $self->rss = JsonParser::optionalString($json['rss'] ?? null);
        $self->security = JsonParser::optionalString($json['security'] ?? null);

        return $self;
    }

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

    #region implements JsonSerializable

    /**
     * @inheritDoc
     *
     * @return array<string, mixed>
     */
    #[Override]
    public function jsonSerialize(): mixed
    {
        $result = [];
        if ($this->email !== null) {
            $result['email'] = $this->email;
        }
        if ($this->issues !== null) {
            $result['issues'] = $this->issues;
        }
        if ($this->forum !== null) {
            $result['forum'] = $this->forum;
        }
        if ($this->wiki !== null) {
            $result['wiki'] = $this->wiki;
        }
        if ($this->irc !== null) {
            $result['irc'] = $this->irc;
        }
        if ($this->chat !== null) {
            $result['chat'] = $this->chat;
        }
        if ($this->source !== null) {
            $result['source'] = $this->source;
        }
        if ($this->docs !== null) {
            $result['docs'] = $this->docs;
        }
        if ($this->rss !== null) {
            $result['rss'] = $this->rss;
        }
        if ($this->security !== null) {
            $result['security'] = $this->security;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
