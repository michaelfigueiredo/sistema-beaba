<?php

namespace Source\Support;

use stdClass;

/**
 * Error class
 */
class Error
{

    /**
     * err function
     *
     * @param boolean $status
     * @param string $target
     * @param string $message
     * @return stdClass
     */
    public static function err(bool $status, string $target, string $message): stdClass
    {
        $error = new stdClass();
        $error->success = $status;
        $error->target = $target;
        $error->message = $message;
        return $error;
    }
}
