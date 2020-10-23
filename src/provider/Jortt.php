<?php

namespace JCIT\jortt\provider;

use JCIT\jortt\exceptions\NotSupportedException;
use League\OAuth2\Client\Provider\AbstractProvider;
use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
use League\OAuth2\Client\Provider\ResourceOwnerInterface;
use League\OAuth2\Client\Token\AccessToken;
use League\OAuth2\Client\Tool\BearerAuthorizationTrait;
use Psr\Http\Message\ResponseInterface;

/**
 * Class Jortt
 * @package JCIT\jortt\provider
 */
class Jortt extends AbstractProvider
{
	use BearerAuthorizationTrait;

	/**
	 * The base url to the Jortt API.
	 *
	 * @const string
	 */
	const JORTT_API_URL = 'https://api.jortt.nl';

	/**
	 * The base url to the Jortt web application.
	 *
	 * @const string
	 */
	const JORTT_WEB_URL = 'https://app.jort.nl';

	/**
	 * Shortcuts to the available Jortt scopes.
	 *
	 * In order to access the Jortt API endpoints on behalf of your app user, your
	 * app should request the appropriate scope permissions.
	 *
	 * @see https://developer.jortt.nl/#oauth-2-0-authorization-code
	 */
	const SCOPE_CUSTOMERS_READ = 'customers:read';
	const SCOPE_CUSTOMERS_WRITE = 'customers:write';
	const SCOPE_INVOICES_READ = 'invoices:read';
    const SCOPE_INVOICES_WRITE = 'invoices:write';
    const SCOPE_ORGANIZATIONS_READ = 'organizations:read';

    /**
     * @var string
     */
    private $jorttApiUrl = self::JORTT_API_URL;

    /**
     * @var string
     */
    private $jorttWebUrl = self::JORTT_WEB_URL;

    /**
     * Define Jortt api URL
     *
     * @param string $url
     * @return Jortt
     */
    public function setJorttApiUrl ($url)
    {
        $this->jorttApiUrl = $url;

        return $this;
    }

    /**
     * Define Jortt web URL
     *
     * @param string $url
     * @return Jortt
     */
    public function setJorttWebUrl ($url)
    {
        $this->jorttWebUrl = $url;

        return $this;
    }

	/**
	 * Returns the base URL for authorizing a client.
	 *
	 * Eg. https://oauth.service.com/authorize
	 *
	 * @return string
	 */
	public function getBaseAuthorizationUrl ()
	{
		return $this->jorttWebUrl . '/oauth-provider/oauth/authorize';
	}

	/**
	 * Returns the base URL for requesting an access token.
	 *
	 * Eg. https://oauth.service.com/token
	 *
	 * @param array $params
	 * @return string
	 */
	public function getBaseAccessTokenUrl (array $params)
	{
		return $this->jorttWebUrl . '/oauth/token';
	}

	/**
	 * Returns the URL for requesting the app user's details.
	 *
	 * @param AccessToken $token
	 * @return string
	 */
	public function getResourceOwnerDetailsUrl (AccessToken $token)
	{
		throw new NotSupportedException('Jortt does not have a resource owner endpoint.');
	}

	/**
	 * The Jortt OAuth provider requests access to the organizations.read scope
	 * by default to enable retrieving the app user's details.
	 *
	 * @return string[]
	 */
	protected function getDefaultScopes ()
	{
		return [
			self::SCOPE_ORGANIZATIONS_READ,
		];
	}

	/**
	 * Returns the string that should be used to separate scopes when building
	 * the URL for requesting an access token.
	 *
	 * @return string Scope separator, defaults to ','
	 */
	protected function getScopeSeparator ()
	{
		return ' ';
	}

	/**
	 * Checks a provider response for errors.
	 *
	 * @throws IdentityProviderException
	 * @param  ResponseInterface $response
	 * @param  array|string      $data Parsed response data
	 * @return void
	 */
	protected function checkResponse (ResponseInterface $response, $data)
	{
		if ($response->getStatusCode() >= 400)
		{
			if (isset($data['error']))
			{
				if (isset($data['error']['type']) && isset($data['error']['message'])) {
					$message = sprintf('[%s] %s', $data['error']['type'], $data['error']['message']);
				} else {
					$message = $data['error'];
				}

				if (isset($data['error']['field']))
				{
					$message .= sprintf(' (field: %s)', $data['error']['field']);
				}
			}
			else
			{
				$message = $response->getReasonPhrase();
			}

			throw new IdentityProviderException($message, $response->getStatusCode(), $response);
		}
	}

	/**
	 * Generates a resource owner object from a successful resource owner
	 * details request.
	 *
	 * @param  array       $response
	 * @param  AccessToken $token
	 * @return ResourceOwnerInterface
	 */
	protected function createResourceOwner (array $response, AccessToken $token)
	{
        throw new NotSupportedException('Jortt does not have a resource owner endpoint.');
	}
}
