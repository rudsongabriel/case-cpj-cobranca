<?php
namespace App\Controllers;

use App\Core\Response;
use App\Services\CsvImportService;
use App\Services\CustomerService;

class CustomerController
{
    private $customerService;

    public function __construct()
    {
        $this->customerService = new CustomerService();
    }

    public function index($request)
    {
        $customers = $this->customerService->listCustomers($request->query('search', ''));
        Response::json(array('success' => true, 'data' => $customers));
    }

    public function show($request, $id)
    {
        $customer = $this->customerService->getCustomer($id);
        if (!$customer) {
            Response::json(array('success' => false, 'message' => 'Cliente não encontrado.'), 404);
        }

        Response::json(array('success' => true, 'data' => $customer));
    }

    public function import($request)
    {
        $service = new CsvImportService();
        $result = $service->import($request->file('file'));
        $status = isset($result['status']) ? $result['status'] : 200;
        unset($result['status']);
        Response::json($result, $status);
    }

    public function update($request, $id)
    {
        $result = $this->customerService->updateCustomer($id, $request->input());
        if (!$result['success']) {
            Response::json($result, isset($result['errors']) ? 422 : 404);
        }

        Response::json($result);
    }

    public function delete($request, $id)
    {
        if (!$this->customerService->deleteCustomer($id)) {
            Response::json(array('success' => false, 'message' => 'Cliente não encontrado.'), 404);
        }

        Response::json(array('success' => true, 'message' => 'Registro excluído com sucesso.'));
    }
}
