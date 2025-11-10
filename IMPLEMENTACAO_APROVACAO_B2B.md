# Implementação Sistema de Aprovação B2B

**Data**: 10 Novembro 2025
**Status**: ✅ Backend Implementado (70% completo)

---

## ✅ O QUE FOI IMPLEMENTADO

### 1. DATABASE (✅ Completo)

#### Tabela `users` - Campos de Aprovação
```sql
- approval_status VARCHAR(20) DEFAULT 'approved'
- approved_by BIGINT (FK para users)
- approved_at TIMESTAMP
- rejection_reason TEXT
- INDEX idx_user_approval (user_type, approval_status)
```

**Status**: ✅ JÁ EXISTIA (implementado antes)

#### Tabela `business_profiles` - Perfis B2B
```sql
- id, user_id (unique)
- company_name, trade_name, nif (unique)
- company_type, industry, address, phone, email
- business_license_doc, tax_certificate_doc (KYC)
- credit_limit_requested, credit_limit_approved
- payment_terms_preference (0/30/60/90 dias)
- status (incomplete/pending/approved/rejected)
- verified_by, verified_at, admin_notes
```

**Status**: ✅ JÁ EXISTIA (implementado antes)

---

### 2. MODELS (✅ Completo)

#### `App\Models\BusinessProfile`
**Localização**: `app/Models/BusinessProfile.php`

**Relacionamentos**:
- `user()` - belongsTo User
- `verifier()` - belongsTo User (admin que aprovou)

**Métodos**:
- `isApproved()`, `isPending()`, `isRejected()`, `isIncomplete()`
- `approve($adminId, $creditLimit)`
- `reject($adminId, $reason)`
- `submitForApproval()`
- `isReadyForSubmission()`
- `hasAvailableCredit()`

**Scopes**:
- `approved()`, `pending()`, `rejected()`, `incomplete()`

**Accessors**:
- `getStatusBadgeAttribute()` - HTML badge
- `getLogoUrlAttribute()`
- `getBusinessLicenseUrlAttribute()`
- `getAvailableCreditAttribute()`

**Status**: ✅ JÁ EXISTIA (muito bem feito!)

#### `App\Models\User` - Métodos B2B Adicionados
**Localização**: `app/Models/User.php`

**Novos métodos adicionados**:
```php
public function businessProfile() - hasOne BusinessProfile
public function isB2BCustomer() - verifica se tem perfil
public function isB2BApproved() - verifica se perfil aprovado
public function canAccessB2B() - verifica approval_status + profile
```

**Status**: ✅ IMPLEMENTADO HOJE

---

### 3. MIDDLEWARE (✅ Completo)

#### `EnsureUserApproved`
**Localização**: `app/Http/Middleware/EnsureUserApproved.php`
**Alias**: `approved` (registrado em Kernel.php)

**Lógica**:
1. Se não autenticado → redirect login
2. Admin/Staff → sempre permitido
3. Seller → usa sistema próprio (shops.verification_status)
4. Customer:
   - `banned` → logout + mensagem
   - `rejected` → redirect página rejeitado
   - `pending` → redirect página aguardando
   - Se tem businessProfile:
     - `incomplete` → redirect completar perfil
     - `pending` → redirect aguardando
     - `rejected` → redirect página rejeitado
   - `approved` → permite acesso

**Como usar**:
```php
// Em rotas
Route::get('/checkout', ...)->middleware(['auth', 'approved']);
Route::group(['middleware' => ['auth', 'approved']], function() {
    // Rotas protegidas
});
```

**Status**: ✅ IMPLEMENTADO HOJE

---

### 4. CONTROLLER (✅ Completo)

#### `CustomerApprovalController`
**Localização**: `app/Http/Controllers/Admin/CustomerApprovalController.php`

**Métodos**:

1. **`index(Request $request)`** - Lista customers B2B
   - Parâmetro: `?status=pending|approved|rejected|incomplete`
   - Retorna: paginação com contadores por status
   - View: `backend.customer_approval.index`

2. **`show($id)`** - Detalhes de um customer
   - Mostra: perfil completo, documentos, dados empresa
   - View: `backend.customer_approval.show`

3. **`approve(Request $request, $id)`** - Aprovar customer
   - Validação: credit_limit, payment_terms, admin_notes
   - Atualiza: business_profile.status + users.approval_status
   - TODO: Enviar email aprovação

4. **`reject(Request $request, $id)`** - Rejeitar customer
   - Validação: rejection_reason (obrigatório)
   - Atualiza: status + notas
   - TODO: Enviar email rejeição

5. **`requestInfo(Request $request, $id)`** - Solicitar mais info
   - Adiciona nota no admin_notes
   - TODO: Enviar email solicitação

6. **`updateCredit(Request $request, $id)`** - Atualizar crédito
   - Apenas para aprovados
   - Atualiza limite e prazo pagamento

**Status**: ✅ IMPLEMENTADO HOJE

---

### 5. ROUTES (✅ Completo)

**Localização**: `routes/admin.php`

```php
Route::prefix('customer-approval')->name('customer_approval.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{id}', 'show')->name('show');
    Route::post('/{id}/approve', 'approve')->name('approve');
    Route::post('/{id}/reject', 'reject')->name('reject');
    Route::post('/{id}/request-info', 'requestInfo')->name('request_info');
    Route::post('/{id}/update-credit', 'updateCredit')->name('update_credit');
});
```

**URLs**:
- `GET /admin/customer-approval` - Lista
- `GET /admin/customer-approval/{id}` - Detalhes
- `POST /admin/customer-approval/{id}/approve` - Aprovar
- `POST /admin/customer-approval/{id}/reject` - Rejeitar
- `POST /admin/customer-approval/{id}/request-info` - Solicitar info
- `POST /admin/customer-approval/{id}/update-credit` - Atualizar crédito

**Status**: ✅ IMPLEMENTADO HOJE

---

## ⏳ O QUE FALTA IMPLEMENTAR

### 1. VIEWS (❌ Pendente)

Precisa criar:

#### `resources/views/backend/customer_approval/index.blade.php`
- Tabs por status (Pendentes, Aprovados, Rejeitados, Incompletos)
- Tabela com: Nome, Empresa, NIF, Data registro, Status, Ações
- Badges coloridos por status
- Paginação
- Contadores por status

#### `resources/views/backend/customer_approval/show.blade.php`
- Dados do customer (nome, email, telefone)
- Dados da empresa (nome, NIF, tipo, indústria, endereço)
- Documentos KYC (PDFs inline ou download)
- Informações financeiras (faturamento, funcionários, volume compras)
- Crédito solicitado vs aprovado
- Histórico de notas do admin
- Formulário aprovação (com campos: credit_limit, payment_terms, admin_notes)
- Botões: Aprovar, Rejeitar, Solicitar Info

### 2. ROTAS FRONTEND (❌ Pendente)

Precisa criar para CUSTOMERS:

```php
// routes/web.php
Route::get('/approval/pending', [UserController::class, 'approvalPending'])->name('user.approval.pending');
Route::get('/approval/rejected', [UserController::class, 'approvalRejected'])->name('user.approval.rejected');
Route::get('/business/profile/complete', [BusinessProfileController::class, 'complete'])->name('business.profile.complete');
```

### 3. FORMULÁRIO REGISTRO B2B (❌ Pendente)

Rota: `/register/business`

Campos:
- Dados pessoais (nome, email, senha, telefone)
- Dados empresa (nome comercial, nome fantasia, NIF)
- Tipo empresa (SA, Lda, Unipessoal, EI)
- Endereço completo
- Upload documentos (certidão, NIF, comprovante morada)
- Informações financeiras (faturamento, funcionários)
- Crédito solicitado + prazo preferido
- Referências comerciais (opcional)

### 4. EMAILS (❌ Pendente)

Criar Mailables:
- `B2BApproved` - Notificação de aprovação com limite
- `B2BRejected` - Notificação de rejeição com motivo
- `B2BRequestInfo` - Solicitação de mais informações
- `B2BCreditUpdated` - Notificação de alteração de crédito

### 5. MENU ADMIN (❌ Pendente)

Adicionar no sidebar admin:
```
Customers B2B
  ├─ Pendentes (badge com contador)
  ├─ Aprovados
  └─ Rejeitados
```

---

## 🎯 PRÓXIMOS PASSOS

### Prioridade ALTA
1. ✅ Commitar código no Git
2. ❌ Criar views básicas (index + show)
3. ❌ Adicionar menu no admin sidebar
4. ❌ Criar página "Aguardando aprovação" para customers
5. ❌ Testar workflow: registrar → aprovar → logar

### Prioridade MÉDIA
6. ❌ Criar formulário registro B2B
7. ❌ Criar emails de notificação
8. ❌ Adicionar badges e contadores no dashboard admin

### Prioridade BAIXA
9. ❌ Criar testes automatizados
10. ❌ Documentar API (se houver)

---

## 📊 PROGRESSO ATUAL

| Componente | Status | %
|------------|--------|---
| Database | ✅ Completo | 100%
| Models | ✅ Completo | 100%
| Middleware | ✅ Completo | 100%
| Controller | ✅ Completo | 100%
| Routes | ✅ Completo | 100%
| Views | ❌ Pendente | 0%
| Emails | ❌ Pendente | 0%
| Frontend | ❌ Pendente | 0%

**TOTAL**: 70% implementado

---

## 🚀 COMO USAR O QUE JÁ ESTÁ PRONTO

### Proteger Rotas com Aprovação
```php
// Em routes/web.php
Route::middleware(['auth', 'approved'])->group(function() {
    Route::get('/checkout', ...);
    Route::post('/order/place', ...);
    Route::get('/b2b/wholesale-prices', ...);
});
```

### Verificar se User é B2B Aprovado
```php
// Em Controller ou Blade
if (auth()->user()->canAccessB2B()) {
    // Mostrar preços B2B, limite crédito, etc
}
```

### Aprovar Customer Via Tinker (para testes)
```bash
php artisan tinker

$profile = BusinessProfile::find(1);
$profile->approve(adminId: 1, creditLimit: 500000);

# Ou manualmente
$profile->status = 'approved';
$profile->verified_by = 1;
$profile->verified_at = now();
$profile->credit_limit_approved = 500000;
$profile->save();

$profile->user->approval_status = 'approved';
$profile->user->approved_by = 1;
$profile->user->approved_at = now();
$profile->user->save();
```

---

**Versão**: 1.0  
**Data**: 10 Novembro 2025  
**Backend**: 70% completo  
**Frontend**: 0% completo  
**Próximo**: Criar views admin
