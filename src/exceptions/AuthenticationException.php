<?php

declare(strict_types=1);

namespace JCIT\jortt\exceptions;

/**
 * There was no access token given, i.e. because the client credentials or the requested scopes are not valid.
 */
class AuthenticationException extends JorttException
{
}
