<?php
namespace App\Services;

class CsvImportService
{
    private $customerService;

    public function __construct()
    {
        $this->customerService = new CustomerService();
    }

    public function import($file)
    {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return array('success' => false, 'message' => 'Arquivo CSV não enviado corretamente.', 'status' => 422);
        }

        $handle = fopen($file['tmp_name'], 'r');
        if (!$handle) {
            return array('success' => false, 'message' => 'Não foi possível ler o arquivo.', 'status' => 422);
        }

        $headers = fgetcsv($handle, 0, ';');
        if (!$headers) {
            fclose($handle);
            return array('success' => false, 'message' => 'CSV vazio ou inválido.', 'status' => 422);
        }

        $headers = $this->normalizeHeaders($headers);
        $imported = 0;
        $failed = array();
        $line = 1;

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            $line++;

            if (count(array_filter($row)) === 0) {
                continue;
            }

            $data = $this->mapRow($headers, $row);
            $result = $this->customerService->saveImported($data);

            if ($result['success']) {
                $imported++;
            } else {
                $failed[] = array('line' => $line, 'errors' => $result['errors']);
            }
        }

        fclose($handle);

        return array(
            'success' => count($failed) === 0,
            'message' => $imported . ' registro(s) importado(s).',
            'imported' => $imported,
            'failed' => $failed,
            'status' => count($failed) === 0 ? 200 : 207
        );
    }

    private function normalizeHeaders($headers)
    {
        $normalized = array();
        foreach ($headers as $header) {
            $key = strtolower(trim($this->removeBom($header)));
            $key = $this->withoutAccents($key);
            $key = str_replace(array(' ', '-', '/'), '_', $key);

            $aliases = array(
                'nome' => 'name',
                'cliente' => 'name',
                'cpf' => 'cpf',
                'e_mail' => 'email',
                'email' => 'email',
                'telefone' => 'phone',
                'celular' => 'phone',
                'endereco' => 'address',
                'cidade' => 'city',
                'uf' => 'state',
                'estado' => 'state',
                'data_nascimento' => 'birth_date',
                'nascimento' => 'birth_date',
                'valor_divida' => 'debt_amount',
                'divida' => 'debt_amount',
                'valor' => 'debt_amount',
                'vencimento' => 'due_date',
                'data_vencimento' => 'due_date',
                'status' => 'status'
            );

            $normalized[] = isset($aliases[$key]) ? $aliases[$key] : $key;
        }

        return $normalized;
    }

    private function mapRow($headers, $row)
    {
        $data = array();
        foreach ($headers as $index => $header) {
            $data[$header] = isset($row[$index]) ? $row[$index] : '';
        }
        return $data;
    }

    private function removeBom($value)
    {
        return preg_replace('/^\xEF\xBB\xBF/', '', $value);
    }

    private function withoutAccents($value)
    {
        $from = array('á','à','ã','â','é','ê','í','ó','õ','ô','ú','ü','ç');
        $to = array('a','a','a','a','e','e','i','o','o','o','u','u','c');
        return str_replace($from, $to, $value);
    }
}
