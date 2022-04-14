<?php

namespace onedesign\greenhousejobs\services;

use Craft;
use craft\base\Component;
use craft\helpers\Json;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use onedesign\greenhousejobs\Greenhousejobs;

/**
 *
 * @property-read string $baseUri
 */
class Api extends Component
{
    /** @var Client */
    private $client = null;

    /** @var string */
    const BASE_URI_FORMAT = 'https://boards-api.greenhouse.io/v1/boards/%s/';

    /**
     * @return string
     */
    public function getBaseUri(): string
    {
        $settingToken = Greenhousejobs::getInstance()->settings->jobBoardToken;
        $jobBoardToken = Craft::parseEnv($settingToken);
        return sprintf(self::BASE_URI_FORMAT, $jobBoardToken);
    }

    /**
     * Get our API Client
     *
     * @return Client
     */
    public function getClient(): Client
    {
        if (!$this->client) {
            $this->client = Craft::createGuzzleClient([
                'base_uri' => $this->getBaseUri()
            ]);
        }

        return $this->client;
    }

    public function request($path, $method = 'GET', $options = [])
    {
        try {
            $client = $this->getClient();
            $response = $client->request($method, $path, $options);
            return Json::decode($response->getBody(), false);
        } catch (ClientException $exception) {
            Craft::error("Non-200 status code received from Greenhouse API: '" . $exception->getMessage() . "'", __METHOD__);
            return [];
        } catch (ServerException $exception) {
            Craft::error("The Guzzle Request to the Greenhouse API returned an error: '" . $exception->getMessage() . "'", __METHOD__);

            return [];
        }
    }
}
