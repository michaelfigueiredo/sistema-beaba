<?php

namespace Source\Support;

use Stichoza\GoogleTranslate\GoogleTranslate;

/**
 * Encrypt class
 */
class Translate
{

    public static $instance;

    /**
     * translate function
     *
     * @param string $language
     * @return void
     */
    public static function translate(string $term, string $language = "pt"): ?string
    {
        if (empty(self::$instance)) {
            try {
                self::$instance = new GoogleTranslate($language);
            } catch (\PDOException $exception) {
                var_dump($exception);
                return null;
            }
        }

        return self::$instance->translate($term);
    }
}
