<?php
namespace App\Core;

class Request
{
    public function method()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function path()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        return rtrim($uri, '/') ? rtrim($uri, '/') : '/';
    }

    public function query($key, $default = null)
    {
        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }

    public function input()
    {
        $body = file_get_contents('php://input');
        $data = json_decode($body, true);
        return is_array($data) ? $data : $_POST;
    }

    public function file($key)
    {
        return isset($_FILES[$key]) ? $_FILES[$key] : null;
    }
}
