<?php

namespace App\Exceptions;

use Exception;

class FormErrorMsgException extends Exception
{
    private string $name;

    // $nameにはinputタグのname属性名を、$messageには表示させたいエラーメッセージを格納して使用
    public function __construct(string $name, string $message)
    {
        parent::__construct($message);
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }
}
