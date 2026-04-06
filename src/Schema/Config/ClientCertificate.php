<?php

declare(strict_types=1);

namespace Manychois\Composery\Schema\Config;

/**
 * Represents a client certificate for mutual TLS authentication.
 */
final class ClientCertificate
{
    /** Path to the local certificate file. */
    public string $localCert = '';

    /** Path to the local private key file. */
    public ?string $localPk = null;

    /** Passphrase for the private key. */
    public ?string $passphrase = null;
}
