<?php
/**
 * Input Validator Class
 */

namespace App\Helpers;

class Validator
{
    private array $errors = [];
    private array $data = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Validate required field
     */
    public function required(string $field, ?string $message = null): self
    {
        if (empty($this->data[$field])) {
            $this->errors[$field] = $message ?? ucfirst($field) . ' is required.';
        }
        return $this;
    }

    /**
     * Validate email
     */
    public function email(string $field, ?string $message = null): self
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?? 'Please enter a valid email address.';
        }
        return $this;
    }

    /**
     * Validate minimum length
     */
    public function min(string $field, int $length, ?string $message = null): self
    {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->errors[$field] = $message ?? ucfirst($field) . " must be at least {$length} characters.";
        }
        return $this;
    }

    /**
     * Validate maximum length
     */
    public function max(string $field, int $length, ?string $message = null): self
    {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->errors[$field] = $message ?? ucfirst($field) . " must not exceed {$length} characters.";
        }
        return $this;
    }

    /**
     * Validate fields match
     */
    public function match(string $field, string $matchField, ?string $message = null): self
    {
        if (($this->data[$field] ?? '') !== ($this->data[$matchField] ?? '')) {
            $this->errors[$field] = $message ?? ucfirst($field) . ' does not match.';
        }
        return $this;
    }

    /**
     * Validate unique in database
     */
    public function unique(string $field, string $table, ?int $exceptId = null, ?string $message = null): self
    {
        if (!empty($this->data[$field])) {
            $db = \App\Config\Database::getInstance();
            
            $sql = "SELECT id FROM {$table} WHERE {$field} = ?";
            $params = [$this->data[$field]];
            
            if ($exceptId) {
                $sql .= " AND id != ?";
                $params[] = $exceptId;
            }
            
            $exists = $db->fetchOne($sql, $params);
            
            if ($exists) {
                $this->errors[$field] = $message ?? ucfirst($field) . ' is already taken.';
            }
        }
        return $this;
    }

    /**
     * Validate numeric
     */
    public function numeric(string $field, ?string $message = null): self
    {
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = $message ?? ucfirst($field) . ' must be a number.';
        }
        return $this;
    }

    /**
     * Validate URL
     */
    public function url(string $field, ?string $message = null): self
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_URL)) {
            $this->errors[$field] = $message ?? 'Please enter a valid URL.';
        }
        return $this;
    }

    /**
     * Validate in array
     */
    public function in(string $field, array $allowed, ?string $message = null): self
    {
        if (!empty($this->data[$field]) && !in_array($this->data[$field], $allowed)) {
            $this->errors[$field] = $message ?? 'Please select a valid option.';
        }
        return $this;
    }

    /**
     * Custom validation rule
     */
    public function custom(string $field, callable $callback, ?string $message = null): self
    {
        if (!empty($this->data[$field]) && !$callback($this->data[$field])) {
            $this->errors[$field] = $message ?? ucfirst($field) . ' is invalid.';
        }
        return $this;
    }

    /**
     * Check if validation passed
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Check if validation failed
     */
    public function fails(): bool
    {
        return !$this->passes();
    }

    /**
     * Get all errors
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Get first error
     */
    public function firstError(): ?string
    {
        return $this->errors[array_key_first($this->errors)] ?? null;
    }

    /**
     * Get error for specific field
     */
    public function error(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    /**
     * Store errors in session
     */
    public function storeErrors(): void
    {
        $_SESSION['validation_errors'] = $this->errors;
    }

    /**
     * Get validation errors from session
     */
    public static function getErrors(): array
    {
        $errors = $_SESSION['validation_errors'] ?? [];
        unset($_SESSION['validation_errors']);
        return $errors;
    }

    /**
     * Check if field has error
     */
    public static function hasError(string $field): bool
    {
        return isset($_SESSION['validation_errors'][$field]);
    }
}
