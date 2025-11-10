<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BusinessProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\B2B\RegistrationReceived;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BusinessRegistrationController extends Controller
{
    /**
     * Mostrar formulário de registro B2B
     */
    public function showForm()
    {
        return view('frontend.auth.business_register');
    }
    
    /**
     * Processar registro de empresa B2B
     */
    public function register(Request $request)
    {
        // Validação
        $validator = Validator::make($request->all(), [
            // Dados pessoais
            'name' => 'required|string|max:191',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            
            // Dados empresa
            'company_name' => 'required|string|max:191',
            'trade_name' => 'nullable|string|max:191',
            'nif' => 'required|string|max:20|unique:business_profiles,nif',
            'company_registration_number' => 'nullable|string|max:50',
            'company_type' => 'nullable|in:SA,Lda,Unipessoal,EI,Outro',
            'industry' => 'nullable|string|max:191',
            
            // Endereço
            'company_address' => 'required|string',
            'company_city' => 'nullable|string|max:100',
            'company_postal_code' => 'nullable|string|max:20',
            'company_phone' => 'required|string|max:20',
            'company_email' => 'nullable|email|max:191',
            'website' => 'nullable|url|max:191',
            
            // Financeiro
            'annual_revenue_range' => 'nullable|in:0-500k,500k-1M,1M-5M,5M+',
            'employee_count_range' => 'nullable|in:1-10,11-50,51-200,200+',
            'purchasing_volume_estimate' => 'nullable|numeric|min:0',
            'credit_limit_requested' => 'nullable|numeric|min:0',
            'payment_terms_preference' => 'nullable|in:0,30,60,90',
            
            // Documentos
            'business_license_doc' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'tax_certificate_doc' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            
            // Outros
            'delivery_notes' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }
        
        DB::beginTransaction();
        try {
            // 1. Criar User
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'user_type' => 'customer',
                'approval_status' => 'pending', // Aguarda aprovação
            ]);
            
            // 2. Upload documentos
            $businessLicensePath = null;
            $taxCertificatePath = null;
            
            if ($request->hasFile('business_license_doc')) {
                $businessLicensePath = $request->file('business_license_doc')->store('uploads/business_documents', 'public');
            }
            
            if ($request->hasFile('tax_certificate_doc')) {
                $taxCertificatePath = $request->file('tax_certificate_doc')->store('uploads/business_documents', 'public');
            }
            
            // 3. Criar BusinessProfile
            $profile = BusinessProfile::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
                'trade_name' => $request->trade_name,
                'nif' => $request->nif,
                'company_registration_number' => $request->company_registration_number,
                'company_type' => $request->company_type,
                'industry' => $request->industry,
                'company_address' => $request->company_address,
                'company_city' => $request->company_city,
                'company_postal_code' => $request->company_postal_code,
                'company_country' => 'Angola',
                'company_phone' => $request->company_phone,
                'company_email' => $request->company_email,
                'website' => $request->website,
                'business_license_doc' => $businessLicensePath,
                'tax_certificate_doc' => $taxCertificatePath,
                'annual_revenue_range' => $request->annual_revenue_range,
                'employee_count_range' => $request->employee_count_range,
                'purchasing_volume_estimate' => $request->purchasing_volume_estimate,
                'credit_limit_requested' => $request->credit_limit_requested ?? 0,
                'payment_terms_preference' => $request->payment_terms_preference ?? '0',
                'delivery_notes' => $request->delivery_notes,
                'status' => 'pending', // Aguarda aprovação
            ]);
            
            DB::commit();
            
            // Enviar email de confirmação de registro
            Mail::to($user->email)->send(new RegistrationReceived($user, $profile));
            
            // TODO: Notificar admin via email
            // Mail::to(config('mail.admin'))->send(new NewB2BApplication($profile));
            
            // Login automático
            auth()->login($user);
            
            // Redirecionar para página de aguardando aprovação
            return redirect()->route('user.approval.pending')
                ->with('success', translate('Your B2B registration has been submitted successfully! Our team will review your application within 24-48 hours.'));
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->with('error', translate('An error occurred during registration. Please try again.') . ' ' . $e->getMessage())
                ->withInput();
        }
    }
}
