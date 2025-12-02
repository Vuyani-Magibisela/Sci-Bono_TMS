<?php

namespace App\Core;

/**
 * Input Validation Engine
 *
 * Provides comprehensive input validation with fluent rule syntax.
 * Supports common validation rules and custom validators.
 *
 * Usage:
 * $validator = new Validator($data, [
 *     'email' => 'required|email|unique:users,email',
 *     'password' => 'required|min:8|password'
 * ]);
 *
 * if ($validator->fails()) {
 *     $errors = $validator->errors();
 * }
 */
class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];
    private Database $db;

    /**
     * @param array $data Data to validate
     * @param array $rules Validation rules (field => rule string)
     */
    public function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->db = Application::getInstance()->getDatabase();
    }

    /**
     * Validate all fields
     *
     * @return bool True if validation passes, false otherwise
     */
    public function validate(): bool
    {
        $this->errors = [];

        foreach ($this->rules as $field => $rulesString) {
            $rules = explode('|', $rulesString);

            foreach ($rules as $rule) {
                $this->applyRule($field, $rule);
            }
        }

        return empty($this->errors);
    }

    /**
     * Check if validation failed
     */
    public function fails(): bool
    {
        return !$this->validate();
    }

    /**
     * Check if validation passed
     */
    public function passes(): bool
    {
        return $this->validate();
    }

    /**
     * Get all validation errors
     *
     * @return array Errors indexed by field name
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Apply a single validation rule to a field
     */
    private function applyRule(string $field, string $rule): void
    {
        // Parse rule (e.g., "min:8" becomes rule="min" param="8")
        $parts = explode(':', $rule, 2);
        $ruleName = $parts[0];
        $parameter = $parts[1] ?? null;

        $value = $this->data[$field] ?? null;

        // Get validation method
        $method = 'validate' . ucfirst($ruleName);

        if (!method_exists($this, $method)) {
            // Handle parameterized rules
            if ($parameter !== null) {
                $this->validateParameterized($field, $ruleName, $parameter, $value);
            }
            return;
        }

        // Call validation method
        if (!$this->$method($field, $value, $parameter)) {
            $this->addError($field, $ruleName, $parameter);
        }
    }

    /**
     * Handle parameterized validation rules
     */
    private function validateParameterized(string $field, string $rule, string $parameter, $value): void
    {
        switch ($rule) {
            case 'min':
                if (!$this->validateMin($field, $value, $parameter)) {
                    $this->addError($field, 'min', $parameter);
                }
                break;

            case 'max':
                if (!$this->validateMax($field, $value, $parameter)) {
                    $this->addError($field, 'max', $parameter);
                }
                break;

            case 'same':
                if (!$this->validateSame($field, $value, $parameter)) {
                    $this->addError($field, 'same', $parameter);
                }
                break;

            case 'unique':
                $params = explode(',', $parameter);
                if (!$this->validateUnique($field, $value, $params)) {
                    $this->addError($field, 'unique');
                }
                break;
        }
    }

    /**
     * Add an error message for a field
     */
    private function addError(string $field, string $rule, ?string $parameter = null): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }

        $this->errors[$field][] = $this->getErrorMessage($field, $rule, $parameter);
    }

    /**
     * Get error message for a validation rule
     */
    private function getErrorMessage(string $field, string $rule, ?string $parameter = null): string
    {
        $fieldName = ucfirst(str_replace('_', ' ', $field));

        $messages = [
            'required' => "{$fieldName} is required.",
            'email' => "{$fieldName} must be a valid email address.",
            'min' => "{$fieldName} must be at least {$parameter} characters.",
            'max' => "{$fieldName} must not exceed {$parameter} characters.",
            'numeric' => "{$fieldName} must be a number.",
            'alpha' => "{$fieldName} may only contain letters.",
            'same' => "{$fieldName} must match {$parameter}.",
            'unique' => "{$fieldName} already exists.",
            'password' => "{$fieldName} must be at least " . PASSWORD_MIN_LENGTH . " characters and include uppercase, lowercase, number, and special character.",
        ];

        return $messages[$rule] ?? "{$fieldName} is invalid.";
    }

    // ==================== Validation Rules ====================

    /**
     * Required: Field must be present and not empty
     */
    private function validateRequired(string $field, $value): bool
    {
        if ($value === null) {
            return false;
        }

        if (is_string($value) && trim($value) === '') {
            return false;
        }

        return true;
    }

    /**
     * Email: Field must be a valid email address
     */
    private function validateEmail(string $field, $value): bool
    {
        if ($value === null || $value === '') {
            return true; // Only check if value provided (use 'required' separately)
        }

        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Min: Field must have minimum length
     */
    private function validateMin(string $field, $value, string $min): bool
    {
        if ($value === null || $value === '') {
            return true; // Only check if value provided
        }

        return strlen((string)$value) >= (int)$min;
    }

    /**
     * Max: Field must not exceed maximum length
     */
    private function validateMax(string $field, $value, string $max): bool
    {
        if ($value === null || $value === '') {
            return true; // Only check if value provided
        }

        return strlen((string)$value) <= (int)$max;
    }

    /**
     * Numeric: Field must be numeric
     */
    private function validateNumeric(string $field, $value): bool
    {
        if ($value === null || $value === '') {
            return true; // Only check if value provided
        }

        return is_numeric($value);
    }

    /**
     * Alpha: Field may only contain letters
     */
    private function validateAlpha(string $field, $value): bool
    {
        if ($value === null || $value === '') {
            return true; // Only check if value provided
        }

        return preg_match('/^[a-zA-Z]+$/', $value) === 1;
    }

    /**
     * Same: Field must match another field
     */
    private function validateSame(string $field, $value, string $otherField): bool
    {
        $otherValue = $this->data[$otherField] ?? null;
        return $value === $otherValue;
    }

    /**
     * Unique: Field value must be unique in database table
     *
     * @param string $field Field name
     * @param mixed $value Field value
     * @param string|array $params [table, column, excludeId] or "table,column,excludeId"
     */
    private function validateUnique(string $field, $value, $params): bool
    {
        if ($value === null || $value === '') {
            return true; // Only check if value provided
        }

        if (is_string($params)) {
            $params = explode(',', $params);
        }

        $table = $params[0];
        $column = $params[1] ?? $field;
        $excludeId = $params[2] ?? null;

        $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = ?";
        $sqlParams = [$value];

        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $sqlParams[] = $excludeId;
        }

        $sql .= " AND deleted_at IS NULL";

        $count = $this->db->fetchColumn($sql, $sqlParams);
        return $count == 0;
    }

    /**
     * Password: Field must meet password strength requirements
     */
    private function validatePassword(string $field, $value): bool
    {
        if ($value === null || $value === '') {
            return true; // Only check if value provided (use 'required' separately)
        }

        $password = (string)$value;

        // Check minimum length
        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            return false;
        }

        // Check uppercase requirement
        if (PASSWORD_REQUIRE_UPPERCASE && !preg_match('/[A-Z]/', $password)) {
            return false;
        }

        // Check lowercase requirement
        if (PASSWORD_REQUIRE_LOWERCASE && !preg_match('/[a-z]/', $password)) {
            return false;
        }

        // Check number requirement
        if (PASSWORD_REQUIRE_NUMBER && !preg_match('/[0-9]/', $password)) {
            return false;
        }

        // Check special character requirement
        if (PASSWORD_REQUIRE_SPECIAL && !preg_match('/[^A-Za-z0-9]/', $password)) {
            return false;
        }

        return true;
    }

    /**
     * Alpha Numeric: Field may only contain letters and numbers
     */
    private function validateAlphaNumeric(string $field, $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        return preg_match('/^[a-zA-Z0-9]+$/', $value) === 1;
    }

    /**
     * Alpha Dash: Field may only contain letters, numbers, dashes, and underscores
     */
    private function validateAlphaDash(string $field, $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        return preg_match('/^[a-zA-Z0-9_-]+$/', $value) === 1;
    }

    /**
     * In: Field value must be in a list of values
     */
    private function validateIn(string $field, $value, string $list): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        $allowedValues = explode(',', $list);
        return in_array($value, $allowedValues);
    }

    /**
     * URL: Field must be a valid URL
     */
    private function validateUrl(string $field, $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Date: Field must be a valid date
     */
    private function validateDate(string $field, $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        return strtotime($value) !== false;
    }
}
