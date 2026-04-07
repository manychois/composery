<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

use JsonSerializable;
use Manychois\Composery\Schema\JsonParser;
use Override;

/**
 * Represents a client certificate for mutual TLS authentication.
 */
final class ClientCertificate implements JsonSerializable
{
    /**
     * Parses a decoded JSON object into a new instance.
     *
     * @param array<mixed, mixed> $json
     */
    public static function parse(array $json): self
    {
        $self = new self();
        $self->localCert = \is_string($json['local_cert'] ?? null) ? $json['local_cert'] : '';
        $self->localPk = JsonParser::optionalString($json['local_pk'] ?? null);
        $self->passphrase = JsonParser::optionalString($json['passphrase'] ?? null);

        return $self;
    }

    /** Path to the local certificate file. */
    public string $localCert = '';

    /** Path to the local private key file. */
    public ?string $localPk = null;

    /** Passphrase for the private key. */
    public ?string $passphrase = null;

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
        if ($this->localCert !== '') {
            $result['local_cert'] = $this->localCert;
        }
        if ($this->localPk !== null) {
            $result['local_pk'] = $this->localPk;
        }
        if ($this->passphrase !== null) {
            $result['passphrase'] = $this->passphrase;
        }

        return $result;
    }

    #endregion implements JsonSerializable
}
