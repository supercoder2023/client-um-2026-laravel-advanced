<?php

namespace App\Support;

use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;

class CurrentFaculty
{
    public function get(): ?Tenant
    {
        return Tenant::current() ?? Auth::user()?->tenant;
    }

    public function id(): ?int
    {
        return $this->get()?->id;
    }

    public function name(): string
    {
        return $this->get()->name ?? config('app.name');
    }
}
