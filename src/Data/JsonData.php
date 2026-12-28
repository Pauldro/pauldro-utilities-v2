<?php namespace Pauldro\UtilityBelt\Data;


class JsonData extends Data {
    public const FIELDS_BOOL = [];
    public const FIELDS_YN_BOOL = [];
    public const FIELDS_NUMERIC = [];
    public const FIELDS_NUMERIC_INT = [];
    public const FIELDS_NUMERIC_FLOAT = [];
    public const FIELDS_STRING = [];
    public const FIELDS_EASY_SET_JSON = [];
    public const JSON_ALIASES = [];
    
    protected array $json = [];

/* =============================================================
    Constructors / Inits
============================================================= */
    public function __construct()
    {
        foreach (static::FIELDS_BOOL as $fieldname) {
            $this->$fieldname = false;
        }
        foreach (static::FIELDS_NUMERIC as $fieldname) {
            $this->$fieldname = 0;
        }
        foreach (static::FIELDS_STRING as $fieldname) {
            $this->$fieldname = '';
        }
    }


/* =============================================================
    Setters
============================================================= */
    public function setJson(array $json): void
    {
        $this->json = $json;
        $this->parseJson();
    }

/* =============================================================
    JSON parsing
============================================================= */
    protected function parseJson(): void
    {
        if (empty($this->json)) {
            return;
        }
        
        $this->parseJsonStringFields();
        $this->parseJsonBoolFields();
        $this->parseJsonIntFields();
        $this->parseJsonFloatFields();
    }

    protected function parseJsonStringFields(): void
    {
        foreach (array_merge(static::FIELDS_STRING) as $field) {
            $key = $field;

            if (array_key_exists($key, $this->json) === false && array_key_exists($field, static::JSON_ALIASES)) {
                $key = static::JSON_ALIASES[$field];
            }
            $this->$field = array_key_exists($key, $this->json) ? $this->json[$key] : '';
        }
    }

    protected function parseJsonBoolFields(): void
    {
        foreach (array_merge(static::FIELDS_BOOL) as $field) {
            $key = $field;

            if (array_key_exists($key, $this->json) === false && array_key_exists($field, static::JSON_ALIASES)) {
                $key = static::JSON_ALIASES[$field];
            }
            $this->$field = array_key_exists($key, $this->json) ? boolval($this->json[$key]) : false;

            if (in_array($field, static::FIELDS_YN_BOOL) && array_key_exists($key, $this->json)) {
                $this->$field = strtoupper($this->json[$key]) == 'Y';
            }
        }
    }

    protected function parseJsonIntFields(): void
    {
        foreach (static::FIELDS_NUMERIC_INT as $field) {
            $key = $field;

            if (array_key_exists($key, $this->json) === false && array_key_exists($field, static::JSON_ALIASES)) {
                $key = static::JSON_ALIASES[$field];
            }
            $this->$field = array_key_exists($key, $this->json) ? intval($this->json[$key]) : 0;
        }
    }

    protected function parseJsonFloatFields(): void
    {
        foreach (static::FIELDS_NUMERIC_FLOAT as $field) {
            $key = $field;

            if (array_key_exists($key, $this->json) === false && array_key_exists($field, static::JSON_ALIASES)) {
                $key = static::JSON_ALIASES[$field];
            }
            $this->$field = array_key_exists($key, $this->json) ? floatval($this->json[$key]) : 0;
        }
    }
}