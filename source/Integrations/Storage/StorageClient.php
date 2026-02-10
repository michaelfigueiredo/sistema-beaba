<?php

declare(strict_types=1);

namespace Source\Integrations\Storage;

/**
 * Stub StorageClient
 * Simula integração com storage (ex: S3, local, GCP).
 */
class StorageClient
{
    /**
     * Armazena um arquivo e retorna a URL pública
     *
     * @param string $path Caminho/Chave no storage
     * @param string $content Conteúdo do arquivo
     * @param string $mimeType Tipo MIME (ex: application/pdf)
     * @return string URL pública simulada
     */
    public function store(string $path, string $content, string $mimeType): string
    {
        // Simula salvamento em storage remoto/local
        return "https://storage.fake/{$path}";
    }
}
