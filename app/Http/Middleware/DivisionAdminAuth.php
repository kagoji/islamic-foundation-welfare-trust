<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class DivisionAdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        
        if(Auth::check())
        {
            if(Auth::user()->user_type=="divisional-administrator")
                return $next($request);
            else{
                return redirect(Auth::user()->user_type.'/dashboard')->with('errormessage','You have not authorized !!');
            }

        }else{
            if ($request->ajax())
            {
                return response('Unauthorized.', 401);
            }
            else
            {
                return redirect()->guest('/')->with('errormessage','Please log in to continue');
            }
        }
    }
}
