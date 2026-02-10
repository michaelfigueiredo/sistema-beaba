<?php

namespace Source\Support;

/**
 * Encrypt class
 */
class Encrypt
{

    /**
     * decrypt function
     *
     * @param string $key
     * @param string $garble
     * @return string
     */
    public static function decrypt(string $garble, string $key = CONF_CRYPT_KEY): string
    {
        list($encrypted_data, $iv) = explode("::", base64_decode($garble), 2);
        return openssl_decrypt($encrypted_data, 'aes-256-cbc', $key, 0, $iv);
    }

    /**
     * encrypt function
     *
     * @param string $key
     * @param string $payload
     * @return string
     */
    public static function encrypt(string $payload, string $key = CONF_CRYPT_KEY): string
    {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length("aes-256-cbc"));
        $encrypted = openssl_encrypt($payload, "aes-256-cbc", $key, 0, $iv);
        return base64_encode($encrypted . '::' . $iv);
    }
}
