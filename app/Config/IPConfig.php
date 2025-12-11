<?php
declare(strict_types=1);
/**
 * Luminova Framework
 *
 * @package Luminova
 * @author Ujah Chigozie Peter
 * @copyright (c) Nanoblock Technology Ltd
 * @license See LICENSE file
 */
namespace App\Config;

use Luminova\Base\AbstractConfig;

final class IPConfig extends AbstractConfig
{
    /**
     * Specifies the IP lookup provider used to retrieve IP information.
     *
     * Supported providers:
     * - `ipapi` - Provides IP geolocation and network information.
     * - `iphub` - Provides IP intelligence, including VPN, proxy, and hosting detection.
     *
     * @var string $apiProvider
     */
    public string $apiProvider = 'iphub';

    /**
     * Specifies the API version used by IPHub.
     *
     * Only applies when `$apiProvider` is set to `iphub`.
     *
     * @var string $ipHubVersion (e.g., `v2`)
     */
    public string $ipHubVersion = 'v2';

    /**
     * API authentication key for the configured IP lookup provider.
     *
     * Obtain the key from the provider's dashboard. Some providers may
     * require authentication or impose request limits without a valid key.
     *
     * @var string $apiKey
     */
    public string $apiKey = '';

    /**
     * Determines whether detailed IP lookup results should be cached.
     *
     * When enabled, IP information is cached to avoid repeated external
     * lookup requests.
     *
     * @var bool $cacheIpDetail
     */
    public bool $cacheIpDetail = true;

    /**
     * Defines the expiration time for cached IP information, in seconds.
     *
     * - `0` - Cache indefinitely (never expire).
     * - `>0` - Cache until the specified expiration time.
     *
     * @var int $cacheExpiration (default: `7 days`)
     */
    public int $cacheExpiration = 604800;

    /**
     * @deprecated Use Security::$trustedProxies instead.
     * 
     * IP addresses or CIDR subnets you trust as proxies.
     * 
     * - Requests coming from these IPs will be treated as trusted.  
     * - Useful if your app is behind a load balancer or CDN.  
     * - Example: `['192.168.1.10', '10.0.0.0/8']`.  
     *
     * @var array<int,string> $trustedProxies
     */
    public array $trustedProxies = [];
}