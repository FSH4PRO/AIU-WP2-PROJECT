<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleAndDepartment
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role, string $department): Response
    {
        $sessionRole = strtolower(trim(session('role_name')));
        $sessionDept = strtolower(trim(session('department_name')));

        $requiredRole = strtolower(trim($role));
        $requiredDept = strtolower(trim($department));

        // 1. تحقق من القسم أولاً (يجب أن يكون القسم متطابق دائماً)
        if ($sessionDept !== $requiredDept) {
            return redirect()->route('dashboard')->with('error', 'هذا القسم ليس من اختصاصك.');
        }

        // 2. تحقق من الرتبة (Logic الهرمي)
        // إذا كان المطلوب موظف، فالمدير والموظف مسموح لهما بالدخول
        // إذا كان المطلوب مدير، فالمدير فقط مسموح له بالدخول
        $isAllowed = false;

        if ($requiredRole === 'employee') {
            // الموظف والمدير كلاهما "موظفون" في القسم
            if ($sessionRole === 'employee' || $sessionRole === 'manager') {
                $isAllowed = true;
            }
        } elseif ($requiredRole === 'manager') {
            // فقط المدير مسموح له بالدخول للمهام الإدارية
            if ($sessionRole === 'manager') {
                $isAllowed = true;
            }
        }

        if ($isAllowed) {
            return $next($request);
        }

        return redirect()->route('dashboard')->with('error', 'هذه الصلاحية محصورة لمدير القسم فقط.');
    }
}
