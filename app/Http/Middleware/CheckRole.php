<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole {
  public function handle(Request $request, Closure $next, ...$roles)
  {
    $user = auth()->user();
    if (!$user) return response()->json(['error'=>'Unauthorized'],401);
    if (empty($roles)) return $next($request);
    if (! in_array($user->role, $roles)) {
      return response()->json(['error'=>'Forbidden'],403);
    }
    return $next($request);
  }
}
