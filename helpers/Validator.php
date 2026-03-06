<?php
/**
 * Input Validator
 */
class Validator
{
    private $errors = [];
    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function required($field, $label = null)
    {
        $label = $label ?: $field;
        if (empty($this->data[$field])) {
            $this->errors[$field] = "{$label} is required.";
        }
        return $this;
    }

    public function email($field, $label = null)
    {
        $label = $label ?: $field;
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label} must be a valid email.";
        }
        return $this;
    }

    public function numeric($field, $label = null)
    {
        $label = $label ?: $field;
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = "{$label} must be a number.";
        }
        return $this;
    }

    public function minLength($field, $min, $label = null)
    {
        $label = $label ?: $field;
        if (!empty($this->data[$field]) && strlen($this->data[$field]) < $min) {
            $this->errors[$field] = "{$label} must be at least {$min} characters.";
        }
        return $this;
    }

    public function unique($field, $table, $column = null, $exceptId = null)
    {
        $column = $column ?: $field;
        if (!empty($this->data[$field])) {
            $sql = "SELECT COUNT(*) as cnt FROM {$table} WHERE {$column} = ?";
            $params = [$this->data[$field]];
            if ($exceptId) {
                $sql .= " AND id != ?";
                $params[] = $exceptId;
            }
            $result = Database::fetch($sql, $params);
            if ($result['cnt'] > 0) {
                $this->errors[$field] = ucfirst($field) . " already exists.";
            }
        }
        return $this;
    }

    public function fails()
    {
        return !empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }

    public function firstError()
    {
        return reset($this->errors);
    }

    public static function sanitize($value)
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeArray($data)
    {
        return array_map([self::class, 'sanitize'], $data);
    }
}
