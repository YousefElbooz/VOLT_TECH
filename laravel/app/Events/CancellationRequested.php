<?php

namespace App\Events;

use App\Models\CancellationRequest;
use Illuminate\Foundation\Events\Dispatchable;

class CancellationRequested
{
    use Dispatchable;

    public CancellationRequest $cancellationRequest;

    public function __construct(CancellationRequest $cancellationRequest)
    {
        $this->cancellationRequest = $cancellationRequest;
    }
}
