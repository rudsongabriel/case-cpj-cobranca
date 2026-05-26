<?php
namespace App\Validators;

class CustomerValidator
{
    public function validate($data)
    {
        $errors = array();

        if (!isset($data['name']) || trim($data['name']) === '') {
            $errors['name'] = 'Nome é obrigatório.';
        }

        if (!isset($data['cpf']) || !$this->isValidCpf($data['cpf'])) {
            $errors['cpf'] = 'CPF inválido.';
        }

        if (isset($data['email']) && trim($data['email']) !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'E-mail inválido.';
        }

        if (isset($data['state']) && trim($data['state']) !== '' && strlen(trim($data['state'])) !== 2) {
            $errors['state'] = 'UF deve ter 2 caracteres.';
        }

        if (isset($data['debt_amount']) && !is_numeric($data['debt_amount'])) {
            $errors['debt_amount'] = 'Valor da dívida deve ser numérico.';
        }

        return $errors;
    }

    private function isValidCpf($cpf)
    {
        $cpf = preg_replace('/\D/', '', $cpf);

        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($t = 9; $t < 11; $t++) {
            $sum = 0;
            for ($c = 0; $c < $t; $c++) {
                $sum += $cpf[$c] * (($t + 1) - $c);
            }

            $digit = ((10 * $sum) % 11) % 10;
            if ((int) $cpf[$t] !== $digit) {
                return false;
            }
        }

        return true;
    }
}
