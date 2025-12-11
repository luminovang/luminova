<?php
declare(strict_types=1);
/**
 * Luminova Framework file task scheduler for managing background tasks.
 *
 * @package Luminova
 * @author Ujah Chigozie Peter
 * @copyright (c) Nanoblock Technology Ltd
 * @license See LICENSE file
 */
namespace App\Tasks;

use Luminova\Base\AbstractTaskScheduler;

final class TaskScheduler extends AbstractTaskScheduler
{
  /**
   * {@inheritdoc}
   */
  protected function onCreate(): void {}

  /**
   * {@inheritdoc}
   * 
   * Schedule the task for execution.
   */
  protected function schedule(): void 
  {
    /**
     * $this->service('ExampleCommand::class, 'fooMethod')
     *   ->seconds(5)
     *   ->log(Luminova\Funcs\root('/writeable/log/', 'cron.log'));
     */
  }
}
