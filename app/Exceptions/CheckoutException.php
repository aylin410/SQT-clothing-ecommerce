<?php

namespace App\Exceptions;

use Illuminate\Contracts\Debug\ShouldntReport;
use RuntimeException;

class CheckoutException extends RuntimeException implements ShouldntReport {}
