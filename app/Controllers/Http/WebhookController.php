<?php
declare(strict_types=1);
/**
 * Luminova Framework Webhook example
 *
 * @package Luminova
 * @author Ujah Chigozie Peter
 * @copyright (c) Nanoblock Technology Ltd
 * @license See LICENSE file
 */
namespace App\Controllers\Http;

use Luminova\Http\Webhook;
use Luminova\Attributes\Route;
use Luminova\Attributes\Prefix;
use function Luminova\Funcs\root;
use Luminova\Base\Http\AbstractController;

#[Prefix('/webhook/(:base)', exclude: ['api'])]
class WebhookController extends AbstractController 
{
    /**
     * Webhook instance.
     *
     * @var Webhook|null
     */
    private ?Webhook $webhook = null;

    /**
     * {@inheritDoc}
     * 
     * Initialize and listen to webhook requests
     */
    protected function onCreate(): void 
    {
        $signature = $this->request->header->get('X-Signature');

        $this->webhook = Webhook::listen($signature)
            ->setAcceptEvents('app.test')
            ->setAlgo('sha256')
            ->setSecret('your-secret-key');

        // Set localhost for testing only
        $this->webhook->setAllowedOrigins([
            'localhost'
        ])->setAllowEmptyOrigin(true);
    }

    /**
     * Handle incoming webhook request for test.
     * 
     * @return int Return status code.
     */
    #[Route('/webhook/test', methods: ['POST'])]
    public function test(): int
    {
        return $this->webhook->unpack(function(mixed $payload): int {
            $path = root('/writeable/', 'webhook.test.txt');

            @file_put_contents($path, var_export($payload, true));

            return $this->send([
                'ok' => true
            ]);
        });
    }
}