<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __invoke(string $service): View
    {
        $services = config('safemax.services');
        $selected = collect($services)->first(fn (array $item): bool => $item[0] === $service);

        abort_if($selected === null, 404);

        return view('service', [
            'services' => $services,
            'service' => $selected,
            'detail' => config("service-details.{$service}"),
        ]);
    }
}
