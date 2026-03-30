<?php
/**
 * PHPMailer Exception class.
 * Minimal bundled version for portfolio use.
 */
namespace PHPMailer\PHPMailer;

class Exception extends \Exception
{
    public function errorMessage(): string
    {
        return $this->getMessage();
    }
}
