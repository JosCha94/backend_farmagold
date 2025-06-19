<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        try {
            // Get the authenticated user (which implicitly validates the token)
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return response()->json(['message' => 'User not found or token invalid'], 401);
            }

            // Retrieve the custom claims from the token
            $claims = JWTAuth::parseToken()->getPayload();
            $userRoles = $claims->get('roles'); // This will give you the array of roles

            // If you passed specific roles to the middleware (e.g., 'admin', 'editor')
            if (!empty($roles)) {
                $hasRole = false;
                foreach ($roles as $role) {
                    if (in_array($role, $userRoles)) {
                        $hasRole = true;
                        break;
                    }
                }

                if (!$hasRole) {
                    return response()->json([
                        'status' => '0',
                        'message' => 'Unauthorized: You do not have the required role.'
                    ], 403);
                }
            }

            // You can also access name and email if needed
            // $userName = $claims->get('name');
            // $userEmail = $claims->get('email');

        } catch (TokenExpiredException $e) {
            return response()->json(['status' => '0', 'message' => 'Token has expired'], 401);
        } catch (TokenInvalidException $e) {
            return response()->json(['status' => '0', 'message' => 'Token is invalid'], 401);
        } catch (JWTException $e) {
            return response()->json(['status' => '0', 'message' => 'Token not provided or other JWT error'], 401);
        }

        return $next($request);
    }
}
