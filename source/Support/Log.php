<?php

namespace Source\Support;

use DateTime;
use Monolog\Handler\BrowserConsoleHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Source\Core\Connect;

/**
 * INSHOCK | Class Log
 *
 * @author Michael Campos <michael@inschok.com.br>
 * @package Source\Support
 */

class Log
{
    /** @var Logger */
    private $logger;

    /**
     * Log constructor.
     */
    public function __construct()
    {

        $log_file_name = (new DateTime())->format("Y-m-d") . ".txt";
        $log_path = __DIR__ . "/../../log/" . $log_file_name;

        $this->logger = new Logger("web");
        // $this->logger->pushHandler(new BrowserConsoleHandler(Logger::DEBUG));
        $this->logger->pushHandler(new StreamHandler($log_path, Logger::WARNING));
    }

    public function log(string $message, array $data, string $type = "warning"): Log
    {
        switch ($type) {
            case "emergency":
                $this->logger->emergency($message, $data);
                break;
            case "alert":
                $this->logger->alert($message, $data);
                break;
            case "critical":
                $this->logger->critical($message, $data);
                break;
            case "error":
                $this->logger->error($message, $data);
                break;
            case "warning":
                $this->logger->warning($message, $data);
                break;
            case "notice":
                $this->logger->notice($message, $data);
                break;
            case "info":
                $this->logger->info($message, $data);
                break;
            case "debug":
                $this->logger->debug($message, $data);
                break;
        }
        return $this;
    }
}
