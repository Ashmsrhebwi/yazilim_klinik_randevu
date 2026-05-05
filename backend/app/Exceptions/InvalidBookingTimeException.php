<?php

namespace App\Exceptions;

use Exception;

class InvalidBookingTimeException extends Exception
{
    protected $message = 'The selected booking time is invalid (past date or too far in advance).';
}
