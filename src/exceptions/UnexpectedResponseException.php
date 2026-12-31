<?php

declare(strict_types=1);

namespace JCIT\jortt\exceptions;

/**
 * Jortt handled the request, but its response does not have the documented format.
 */
class UnexpectedResponseException extends JorttException
{
}
