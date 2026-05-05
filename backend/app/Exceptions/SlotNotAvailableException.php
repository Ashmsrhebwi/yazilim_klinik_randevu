<?php

namespace App\Exceptions;

use Exception;

class SlotNotAvailableException extends Exception
{
    protected $message = 'The selected time slot is no longer available.';
}
