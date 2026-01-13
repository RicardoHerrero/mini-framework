<?php

namespace App\Core;

class Response
{
    public function send(mixed $content): void
    {
        if (is_array($content)) {
            header('Content-Type: application/json');
            echo json_encode($content);
            return;
        }

        echo $content;
    }
}
