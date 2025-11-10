<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserApproved
{
    /**
     * Handle an incoming request.
     *
     * Verifica se o usuário está aprovado para acessar funcionalidades B2B
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Se não estiver autenticado, redireciona para login
        if (!$user) {
            return redirect()->route('login')->with('error', 'Por favor faça login para continuar.');
        }

        // Admin sempre pode acessar
        if ($user->user_type === 'admin' || $user->user_type === 'staff') {
            return $next($request);
        }

        // Sellers usam sistema próprio (shops.verification_status)
        // Este middleware é apenas para CUSTOMERS B2B
        if ($user->user_type === 'seller') {
            return $next($request);
        }

        // Para CUSTOMERS: verificar approval_status
        if ($user->approval_status === 'banned') {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Sua conta foi suspensa. Entre em contato com o suporte.');
        }

        if ($user->approval_status === 'rejected') {
            return redirect()->route('user.approval.rejected')
                ->with('warning', 'Seu cadastro foi rejeitado. Verifique os detalhes.');
        }

        if ($user->approval_status === 'pending') {
            return redirect()->route('user.approval.pending')
                ->with('info', 'Seu cadastro está em análise. Aguarde aprovação.');
        }

        // Se tem businessProfile, verificar se está aprovado
        if ($user->isB2BCustomer()) {
            $profile = $user->businessProfile;
            
            if ($profile->status === 'incomplete') {
                return redirect()->route('business.profile.complete')
                    ->with('warning', 'Complete seu perfil empresarial para continuar.');
            }
            
            if ($profile->status === 'pending') {
                return redirect()->route('user.approval.pending')
                    ->with('info', 'Seu perfil empresarial está em análise.');
            }
            
            if ($profile->status === 'rejected') {
                return redirect()->route('user.approval.rejected')
                    ->with('warning', 'Seu perfil empresarial foi rejeitado.');
            }
        }

        // Usuário aprovado pode prosseguir
        return $next($request);
    }
}
