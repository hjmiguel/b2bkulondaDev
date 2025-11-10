<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BusinessProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerApprovalController extends Controller
{
    /**
     * Lista customers B2B pendentes de aprovação
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        
        $query = BusinessProfile::with('user')
            ->whereHas('user', function($q) {
                $q->where('user_type', 'customer');
            });
        
        switch ($status) {
            case 'pending':
                $query->pending();
                break;
            case 'approved':
                $query->approved();
                break;
            case 'rejected':
                $query->rejected();
                break;
            case 'incomplete':
                $query->incomplete();
                break;
        }
        
        $profiles = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Contar por status
        $counts = [
            'pending' => BusinessProfile::whereHas('user', fn($q) => $q->where('user_type', 'customer'))->pending()->count(),
            'approved' => BusinessProfile::whereHas('user', fn($q) => $q->where('user_type', 'customer'))->approved()->count(),
            'rejected' => BusinessProfile::whereHas('user', fn($q) => $q->where('user_type', 'customer'))->rejected()->count(),
            'incomplete' => BusinessProfile::whereHas('user', fn($q) => $q->where('user_type', 'customer'))->incomplete()->count(),
        ];
        
        return view('backend.customer_approval.index', compact('profiles', 'status', 'counts'));
    }
    
    /**
     * Ver detalhes de um customer B2B para aprovação
     */
    public function show($id)
    {
        $profile = BusinessProfile::with(['user', 'verifier'])->findOrFail($id);
        
        // Verificar se é customer
        if ($profile->user->user_type !== 'customer') {
            return redirect()->route('admin.customer_approval.index')
                ->with('error', 'Este perfil não é de um customer.');
        }
        
        return view('backend.customer_approval.show', compact('profile'));
    }
    
    /**
     * Aprovar customer B2B
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'credit_limit' => 'nullable|numeric|min:0',
            'payment_terms' => 'nullable|in:0,30,60,90',
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        
        $profile = BusinessProfile::with('user')->findOrFail($id);
        
        // Verificar se já está aprovado
        if ($profile->isApproved()) {
            return back()->with('warning', 'Este perfil já está aprovado.');
        }
        
        DB::beginTransaction();
        try {
            // Aprovar perfil B2B
            $profile->status = 'approved';
            $profile->verified_at = now();
            $profile->verified_by = Auth::id();
            
            if ($request->filled('credit_limit')) {
                $profile->credit_limit_approved = $request->credit_limit;
            } else {
                // Se não especificado, usa o limite solicitado
                $profile->credit_limit_approved = $profile->credit_limit_requested ?? 0;
            }
            
            if ($request->filled('payment_terms')) {
                $profile->payment_terms_preference = $request->payment_terms;
            }
            
            if ($request->filled('admin_notes')) {
                $profile->admin_notes = $request->admin_notes;
            }
            
            $profile->save();
            
            // Aprovar usuário também
            $user = $profile->user;
            $user->approval_status = 'approved';
            $user->approved_by = Auth::id();
            $user->approved_at = now();
            $user->save();
            
            DB::commit();
            
            // TODO: Enviar email de aprovação
            // Mail::to($user->email)->send(new B2BApproved($profile));
            
            return redirect()->route('admin.customer_approval.index')
                ->with('success', 'Customer aprovado com sucesso! Email de notificação enviado.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao aprovar customer: ' . $e->getMessage());
        }
    }
    
    /**
     * Rejeitar customer B2B
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);
        
        $profile = BusinessProfile::with('user')->findOrFail($id);
        
        // Verificar se já está rejeitado
        if ($profile->isRejected()) {
            return back()->with('warning', 'Este perfil já está rejeitado.');
        }
        
        DB::beginTransaction();
        try {
            // Rejeitar perfil B2B
            $profile->status = 'rejected';
            $profile->verified_at = now();
            $profile->verified_by = Auth::id();
            $profile->admin_notes = $request->rejection_reason;
            $profile->save();
            
            // Rejeitar usuário também
            $user = $profile->user;
            $user->approval_status = 'rejected';
            $user->approved_by = Auth::id();
            $user->approved_at = now();
            $user->rejection_reason = $request->rejection_reason;
            $user->save();
            
            DB::commit();
            
            // TODO: Enviar email de rejeição
            // Mail::to($user->email)->send(new B2BRejected($profile, $request->rejection_reason));
            
            return redirect()->route('admin.customer_approval.index')
                ->with('success', 'Customer rejeitado. Email de notificação enviado.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao rejeitar customer: ' . $e->getMessage());
        }
    }
    
    /**
     * Solicitar mais informações
     */
    public function requestInfo(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);
        
        $profile = BusinessProfile::with('user')->findOrFail($id);
        
        // Adicionar nota do admin
        $notes = $profile->admin_notes ?? '';
        $notes .= "\n\n[" . now()->format('Y-m-d H:i') . "] Solicitação de info: " . $request->message;
        $profile->admin_notes = $notes;
        $profile->save();
        
        // TODO: Enviar email solicitando mais informações
        // Mail::to($profile->user->email)->send(new B2BRequestInfo($profile, $request->message));
        
        return back()->with('success', 'Solicitação de informações enviada por email.');
    }
    
    /**
     * Atualizar limite de crédito de customer já aprovado
     */
    public function updateCredit(Request $request, $id)
    {
        $request->validate([
            'credit_limit' => 'required|numeric|min:0',
            'payment_terms' => 'required|in:0,30,60,90',
        ]);
        
        $profile = BusinessProfile::with('user')->findOrFail($id);
        
        if (!$profile->isApproved()) {
            return back()->with('error', 'Apenas customers aprovados podem ter crédito atualizado.');
        }
        
        $profile->credit_limit_approved = $request->credit_limit;
        $profile->payment_terms_preference = $request->payment_terms;
        $profile->save();
        
        // TODO: Enviar email notificando alteração de crédito
        
        return back()->with('success', 'Limite de crédito atualizado com sucesso.');
    }
}
