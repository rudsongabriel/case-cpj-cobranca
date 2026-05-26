<?php
namespace App\Models;

class Customer
{
    public static function fields()
    {
        return array(
            'name', 'cpf', 'email', 'phone', 'address', 'city', 'state',
            'birth_date', 'debt_amount', 'due_date', 'status'
        );
    }
}
