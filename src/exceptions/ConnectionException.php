<?php

declare(strict_types=1);

namespace JCIT\jortt\exceptions;

/**
 * There was no response, so it is unknown whether Jortt handled the request.
 */
class ConnectionException extends JorttException
{
}
