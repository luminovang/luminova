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
use Luminova\Storage\Storage;
use function Luminova\Funcs\{
    root,
    base_url,
};

/**
 * Tips:
 *
 * The key `base` is like a document root for your remote or local files.
 * Comment or remove storages configuration you are not using.
 * 
 * @see https://luminova.ng/docs/0.0.0/configs/storage
 * @see https://luminova.ng/docs/0.0.0/files/cloud-storages
 *
 * @return array<string,mixed> Returns the storage adapter configurations.
 */

// ------------------------------------------------------------
// Default storage configuration
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG = [
    Storage::DEFAULT => [
        'visibility' => 'public',
        'directory_visibility' => 'public'
    ]
];

// ------------------------------------------------------------
// Local Filesystem storage
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::LOCAL] = [
    'base' => root('writeable/storages/'),
    'assets' => root('public/assets/'),
    'urls' => [
        'public_url' => base_url('assets/')
    ],
    'lock_flags' => LOCK_EX,
    'disallow_links' => true,
    'visibility' => [
        'file' => [
            'public'  => 0644,
            'private' => 0644,
        ],
        'dir' => [
            'public'  => 0740,
            'private' => 7604,
        ],
    ]
];

// ------------------------------------------------------------
// Memory storage
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::MEMORY] = [
    'readonly' => false
];

// ------------------------------------------------------------
// AWS S3
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::AWS_S3] = [
    'configuration' => [
        'credentials' => [
            'key'    => 'your-key',
            'secret' => 'your-secret',
        ],
        'region' => 'your-region',
        'version' => 'latest',
    ],
    'bucket' => 'bucket-name',
    'base' => 'path/to/base/storage',
    'visibility' => 'public',
    'urls' => [
        'public_url' => []
    ],
];

// ------------------------------------------------------------
// AWS ASYNC S3
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::AWS_ASYNC_S3] = [
    'configuration' => [
        'credentials' => [
            'key'    => 'your-key',
            'secret' => 'your-secret',
        ],
        'region' => 'your-region',
        'version' => 'latest',
    ],
    'bucket' => 'bucket-name',
    'base' => 'path/to/base/storage',
    'visibility' => 'public',
    'urls' => [
        'public_url' => []
    ],
];

// ------------------------------------------------------------
// Azure Blob
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::AZURE_BLOB] = [
    'dns' => 'DSN-STRING-HERE',
    'container' => 'container-name',
    'base' => 'path/to/base/storage',
    'visibility' => 'public',
    'urls' => [
        'public_url' => []
    ],
];

// ------------------------------------------------------------
// Google Cloud
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::GOOGLE_CLOUD] = [
    'configuration' => [],
    'bucket' => 'your-bucket-name',
    'base' => 'path/to/base/storage',
    'urls' => [
        'public_url' => []
    ],
];

// ------------------------------------------------------------
// WebDav
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::WEB_DEV] = [
    'baseurl'  => 'http://your-webdav-server.org/',
    'username' => 'your-bucket-name',
    'password' => 'your-password',
    'urls' => [
        'public_url' => []
    ]
];

// ------------------------------------------------------------
// FTP
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::FTP] = [
    'host'     => 'hostname',
    'root'     => '/root/path/',
    'username' => 'your-username',
    'password' => 'your-password',
];

// ------------------------------------------------------------
// SFTP
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::SFTP_V3] = [
    'host'     => 'localhost',
    'username' => 'your-username',
    'password' => 'your-password',
    'root'     => '/root/path/',
    'port'     => 22,
    'visibility' => []
];

// ------------------------------------------------------------
// ZIP Archive
// ------------------------------------------------------------
$__CLOUD_STORAGE_CONFIG[Storage::ZIP_ARCHIVE] = [
    'path' => '/path/to/zip/'
];

return $__CLOUD_STORAGE_CONFIG;