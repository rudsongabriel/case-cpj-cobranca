<?php
namespace App\Services;

use App\Repositories\CustomerRepository;
use App\Validators\CustomerValidator;

class CustomerService
{
    private $repository;
    private $validator;

    public function __construct()
    {
        $this->repository = new CustomerRepository();
        $this->validator = new CustomerValidator();
    }

    public function listCustomers($search)
    {
        return $this->repository->all(trim($search));
    }

    public function getCustomer($id)
    {
        return $this->repository->find($id);
    }

    public function saveImported($data)
    {
        $prepared = $this->prepare($data);
        $errors = $this->validator->validate($prepared);

        if (count($errors) > 0) {
            return array('success' => false, 'errors' => $errors);
        }

        $this->repository->upsert($prepared);
        return array('success' => true);
    }

    public function updateCustomer($id, $data)
    {
        $prepared = $this->prepare($data);
        $errors = $this->validator->validate($prepared);

        if (count($errors) > 0) {
            return array('success' => false, 'errors' => $errors);
        }

        if (!$this->repository->find($id)) {
            return array('success' => false, 'message' => 'Cliente não encontrado.');
        }

        $this->repository->update($id, $prepared);
        return array('success' => true, 'customer' => $this->repository->find($id));
    }

    public function deleteCustomer($id)
    {
        return $this->repository->delete($id) > 0;
    }

    private function prepare($data)
    {
        return array(
            'name' => $this->value($data, 'name'),
            'cpf' => $this->formatCpf($this->value($data, 'cpf')),
            'email' => $this->value($data, 'email'),
            'phone' => $this->value($data, 'phone'),
            'address' => $this->value($data, 'address'),
            'city' => $this->value($data, 'city'),
            'state' => strtoupper($this->value($data, 'state')),
            'birth_date' => $this->date($this->value($data, 'birth_date')),
            'debt_amount' => $this->money($this->value($data, 'debt_amount')),
            'due_date' => $this->date($this->value($data, 'due_date')),
            'status' => $this->value($data, 'status') ? $this->value($data, 'status') : 'pendente'
        );
    }

    private function value($data, $key)
    {
        return isset($data[$key]) ? trim($data[$key]) : '';
    }

    private function formatCpf($cpf)
    {
        $digits = preg_replace('/\D/', '', $cpf);
        if (strlen($digits) !== 11) {
            return $cpf;
        }
        return substr($digits, 0, 3) . '.' . substr($digits, 3, 3) . '.' . substr($digits, 6, 3) . '-' . substr($digits, 9, 2);
    }

    private function date($value)
    {
        if ($value === '') {
            return null;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        if (preg_match('/^(\d{2})[\/\.](\d{2})[\/\.](\d{4})$/', $value, $matches)) {
            return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
        }

        return null;
    }

    private function money($value)
    {
        if ($value === '') {
            return 0;
        }

        $value = trim($value);
        $hasComma = strpos($value, ',') !== false;
        $hasDot = strpos($value, '.') !== false;

        if ($hasComma && $hasDot) {
            $commaPosition = strrpos($value, ',');
            $dotPosition = strrpos($value, '.');

            if ($commaPosition > $dotPosition) {
                $normalized = str_replace('.', '', $value);
                $normalized = str_replace(',', '.', $normalized);
            } else {
                $normalized = str_replace(',', '', $value);
            }
        } elseif ($hasComma) {
            $normalized = str_replace('.', '', $value);
            $normalized = str_replace(',', '.', $normalized);
        } elseif ($hasDot && preg_match('/^\d+\.\d{1,2}$/', $value)) {
            $normalized = $value;
        } else {
            $normalized = str_replace('.', '', $value);
        }

        return is_numeric($normalized) ? $normalized : $value;
    }
}
