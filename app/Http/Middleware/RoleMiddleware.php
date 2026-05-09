<?php

namespace App\Http\Middleware;
use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class RoleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {

            return $next($request);

        }

        $user = auth()->user();

        return match ($user->role) {

            UserRole::ADMIN
                => redirect()->route('admin.dashboard'),

            UserRole::TEACHER
                => redirect()->route('teacher.dashboard'),

            UserRole::STUDENT
                => redirect()->route('student.dashboard'),

            UserRole::PARENT
                => redirect()->route('parent.dashboard'),

            default
                => abort(403),
        };
    }
}