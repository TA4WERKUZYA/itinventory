<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Office;

class CheckOfficeAccess
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        if (!auth()->check()) {
            abort(401, 'Требуется авторизация.');
        }

        $routeOffice = $request->route('office');

        if ($routeOffice instanceof Office) {
            $office = $routeOffice;
        } elseif ($routeOffice) {
            $office = Office::where('slug', $routeOffice)->first();
            if (!$office) {
                abort(404, 'Офис не найден');
            }
        } else {
            $officeId = session('current_office_id');
            $office = $officeId ? Office::find($officeId) : null;
        }

        if (!$office) {
            abort(404, 'Офис не найден');
        }

        if (!auth()->user()->hasAccessToOffice($office)) {
            abort(403, 'У вас нет доступа к этому офису.');
        }

        session([
            'current_office_id'   => $office->id,
            'current_office_slug' => $office->slug,
        ]);

        return $next($request);
    }
}
