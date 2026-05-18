<?php
declare(strict_types=1);

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];
        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? null;
            $rulesList = is_string($ruleSet) ? explode('|', $ruleSet) : $ruleSet;
            foreach ($rulesList as $rule) {
                $this->applyRule($field, $value, $rule, $data);
            }
        }
        return empty($this->errors);
    }

    private function applyRule(string $field, mixed $value, string $rule, array $data): void
    {
        [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

        match ($name) {
            'required' => ($value === null || $value === '') && $this->add($field, 'Este campo es obligatorio.'),
            'email' => $value && !filter_var((string)$value, FILTER_VALIDATE_EMAIL) && $this->add($field, 'Email inválido.'),
            'min' => is_string($value) && strlen($value) < (int)$param && $this->add($field, "Mínimo {$param} caracteres."),
            'numeric' => $value !== null && $value !== '' && !is_numeric($value) && $this->add($field, 'Debe ser numérico.'),
            'in' => $value && !in_array($value, explode(',', $param ?? ''), true) && $this->add($field, 'Valor no permitido.'),
            default => null,
        };
    }

    private function add(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        foreach ($this->errors as $msgs) {
            return $msgs[0];
        }
        return 'Error de validación.';
    }
}
