<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class isGuest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {

        //cek kalalu di authnya uda ada history login, dia gabole masuk ke login lagi bakal di arahkan balik ke todo
        if(Auth::check()){
          return redirect()->route('dashboard')->with('notAllowed', 'Anda sudah login!');
        }

        //kalau gada stroy login, baru boleh next ke login
        return $next($request);
    }
}
