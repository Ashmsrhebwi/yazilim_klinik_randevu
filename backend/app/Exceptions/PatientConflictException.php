<?php

namespace App\Exceptions;

use Exception;

class PatientConflictException extends Exception
{
    protected $message = 'You already have another appointment at this time.';
}
