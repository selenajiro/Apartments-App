<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
 
public function handle($request, $next)
{
    // قراءة اللغة من الـ Header الذي يرسله الموبايل، والافتراضي 'ar'
    $locale = $request->header('Accept-Language', 'ar');

    // التأكد أن اللغة المرسلة مدعومة في نظامنا
    if (in_array($locale, ['ar', 'en'])) {
        app()->setLocale($locale);
    }

    return $next($request);
}
}