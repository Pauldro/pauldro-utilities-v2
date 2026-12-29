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
    protected const SAVE_JSON = false;
    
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
    Getters
============================================================= */
    public function getJsonArray(): array
    {
        return $this->getArray();
    }
    
/* =============================================================
    Setters
============================================================= */
    public function setJsonArray(array $json): void
    {
        $this->setParsedJson($this->json);

        if (static::SAVE_JSON) {
            $this->json = $json;
        }
    }

/* =============================================================
    JSON parsing
============================================================= */
    protected function setParsedJson(array $json): void
    {
        if (empty($json)) {
            return;
        }
        
        $this->setParsedJsonStringFields($json);
        $this->setParsedJsonBoolFields($json);
        $this->setParsedJsonIntFields($json);
        $this->setParsedJsonFloatFields($json);
    }

    protected function setParsedJsonStringFields(array $json): void
    {
        foreach (array_merge(static::FIELDS_STRING) as $field) {
            $key = $field;

            if (array_key_exists($key, $json) === false && array_key_exists($field, static::JSON_ALIASES)) {
                $key = static::JSON_ALIASES[$field];
            }
            $this->$field = array_key_exists($key, $json) ? $json[$key] : '';
        }
    }

    protected function setParsedJsonBoolFields(array $json): void
    {
        foreach (array_merge(static::FIELDS_BOOL) as $field) {
            $key = $field;

            if (array_key_exists($key, $json) === false && array_key_exists($field, static::JSON_ALIASES)) {
                $key = static::JSON_ALIASES[$field];
            }
            $this->$field = array_key_exists($key, $json) ? boolval($json[$key]) : false;

            if (in_array($field, static::FIELDS_YN_BOOL) && array_key_exists($key, $json)) {
                $this->$field = strtoupper($json[$key]) == 'Y';
            }
        }
    }

    protected function setParsedJsonIntFields(array $json): void
    {
        foreach (static::FIELDS_NUMERIC_INT as $field) {
            $key = $field;

            if (array_key_exists($key, $json) === false && array_key_exists($field, static::JSON_ALIASES)) {
                $key = static::JSON_ALIASES[$field];
            }
            $this->$field = array_key_exists($key, $json) ? intval($json[$key]) : 0;
        }
    }

    protected function setParsedJsonFloatFields(array $json): void
    {
        foreach (static::FIELDS_NUMERIC_FLOAT as $field) {
            $key = $field;

            if (array_key_exists($key, $json) === false && array_key_exists($field, static::JSON_ALIASES)) {
                $key = static::JSON_ALIASES[$field];
            }
            $this->$field = array_key_exists($key, $json) ? floatval($json[$key]) : 0;
        }
    }
}