public function handle(Request $request, Closure $next, $role)
{
    if (auth()->user()->role !== $role) {
        return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
    }
    return $next($request);
}