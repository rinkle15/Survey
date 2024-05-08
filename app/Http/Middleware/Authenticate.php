<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Validation\UnauthorizedException;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        // if ($request->segment(1) == "api") {
        //     return response()->json(["success" => false, 'message' => "Unauthenticated"], 401);
        // } else {
        if ($request->segment(1) == "admin") {
            return route('admin.login');
        } else {
            throw new  UnauthorizedException();
        }
        // }
    }
}
