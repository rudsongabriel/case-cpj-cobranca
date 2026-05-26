<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Customer;
use PDO;

class CustomerRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all($search)
    {
        $sql = 'SELECT * FROM customers';
        $params = array();

        if ($search !== '') {
            $sql .= ' WHERE name LIKE :search OR cpf LIKE :search OR email LIKE :search OR city LIKE :search OR status LIKE :search';
            $params[':search'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY id DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $statement = $this->db->prepare('SELECT * FROM customers WHERE id = :id');
        $statement->execute(array(':id' => (int) $id));
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function upsert($data)
    {
        $fields = Customer::fields();
        $columns = implode(', ', $fields);
        $placeholders = ':' . implode(', :', $fields);
        $updates = array();

        foreach ($fields as $field) {
            if ($field !== 'cpf') {
                $updates[] = $field . ' = VALUES(' . $field . ')';
            }
        }

        $sql = 'INSERT INTO customers (' . $columns . ') VALUES (' . $placeholders . ') '
            . 'ON DUPLICATE KEY UPDATE ' . implode(', ', $updates) . ', updated_at = NOW()';

        $statement = $this->db->prepare($sql);
        $statement->execute($this->params($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $fields = Customer::fields();
        $sets = array();
        foreach ($fields as $field) {
            $sets[] = $field . ' = :' . $field;
        }

        $sql = 'UPDATE customers SET ' . implode(', ', $sets) . ', updated_at = NOW() WHERE id = :id';
        $params = $this->params($data);
        $params[':id'] = (int) $id;

        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->rowCount();
    }

    public function delete($id)
    {
        $statement = $this->db->prepare('DELETE FROM customers WHERE id = :id');
        $statement->execute(array(':id' => (int) $id));
        return $statement->rowCount();
    }

    private function params($data)
    {
        $params = array();
        foreach (Customer::fields() as $field) {
            $params[':' . $field] = isset($data[$field]) ? $data[$field] : null;
        }
        return $params;
    }
}
