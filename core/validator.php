<?php

class Validator
{
    private array $errors = [];

    public function required(string $field, $value)
    {
        if (empty($value)) {
            $this->errors[$field] = "Field {$field} wajib diisi.";
        }

        return $this;
    }

    public function email(string $field, $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Email tidak valid.";
        }

        return $this;
    }

    public function min(string $field, $value, int $length)
    {
        if (strlen($value) < $length) {
            $this->errors[$field] = "{$field} minimal {$length} karakter.";
        }

        return $this;
    }

    public function max(string $field, $value, int $length)
    {
        if (strlen($value) > $length) {
            $this->errors[$field] = "{$field} maksimal {$length} karakter.";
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
}