<?php namespace Pauldro\UtilityBelt\Files;

/**
 * Utility for fetching JSON file contents
 */
class JsonFetcher extends FileFetcher
{
    protected static $instance;

    /**
     * Fetch File Contents
     * @return array
     */
    public function fetch(string $filepath, bool $convertToUtf8 = true): mixed
    {
        if ($this->exists($filepath) === false) {
            $this->errorMsg = 'File not found: ' . $filepath;
            return [];
        }
        if ($convertToUtf8) {
            $this->convertToUtf8($filepath);
        }
        $json = json_decode(file_get_contents($filepath), true);

        if (empty($json)) {
            $this->errorMsg = "The '$filepath' JSON contains errors, JSON ERROR: " . json_last_error();
        }
        return $json;
    }
}
