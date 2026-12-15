<?php

namespace App\Enums;

enum SimulatedPaymentMethod: string
{
    case DemoSuccess = 'demo_success';
    case DemoDecline = 'demo_decline';
}
