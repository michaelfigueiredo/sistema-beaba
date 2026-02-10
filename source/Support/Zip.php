<?php

namespace Source\Support;

use ZipStream\Option\Archive;
use ZipStream\ZipStream;

/**
 * INSHOCK | Class Log
 *
 * @author Michael Campos <michael@inschok.com.br>
 * @package Source\Support
 */

class Zip
{
    /** @var ZipStream */
    private $zip_file;

    /**
     * Log constructor.
     */
    public function __construct(string $file_name = null)
    {

        $options = new Archive();
        $options->setSendHttpHeaders(true);

        $key = md5(time());
        $file_name_data = $key . ".zip";
        if($file_name) {
            $file_name_data = str_slug($file_name);
            $file_name_data .= "-{$key}.zip";
        }
        
        $this->zip_file = new ZipStream($file_name_data, $options);

    }

    /**
     * add function
     *
     * @param string $file_name
     * @param string $file
     * @return Zip
     */
    public function add(string $file_name, string $file): Zip
    {
        $this->zip_file->addFileFromPath($file_name, $file);
        return $this;
    }

    /**
     * finish function
     *
     * @return void
     */
    public function finish(): void
    {
        $this->zip_file->finish();
    }
}
