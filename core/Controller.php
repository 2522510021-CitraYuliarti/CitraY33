<?php
class Controller
{
    public function __construct()
    {
        $this->session = new session();
        $this->load = new class {
            public function view($viewName, $data = [])
            {
                if (!empty($data)) extract($data);
                $file = './view/' . $viewName . '.php';
                if (!file_exists($file)) {
                    echo "<div style='padding:15px;color:#b91c1c;background:#fee2e2;border:1px solid #ef4444;margin:10px;'>
                            View tidak ditemukan: <strong>" . htmlspecialchars($file) . "</strong>
                          </div>";
                    return;
                }
                include $file;
            }

            public function model($modelName)
            {
                require_once './model/' . $modelName . '.php';
                $modelName = basename($modelName);
                return new $modelName();
            }

            public function post($key = null)
            {
                if ($key === null) {
                    return $_POST;
                }
                return $_POST[$key] ?? null;
            }
        };
    }

    public function post($key = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? null;
    }
}