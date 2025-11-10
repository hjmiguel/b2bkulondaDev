# Sistema de Aprovação de Usuários

**Data**: 10 Novembro 2025
**Status Atual**: ✅ Parcialmente Implementado

---

## ✅ Sistema Atual - SELLERS (Vendedores)

### Funcionalidade Implementada

O sistema **JÁ TEM** aprovação para **SELLERS** (vendedores/fornecedores).

#### Campo de Aprovação
```sql
shops:
  - verification_status (int) - 0=Pendente, 1=Aprovado
  - registration_approval (tinyint) - Aprovação de registro
```

#### Rotas Admin (routes/admin.php)
- `/admin/sellers/view/{id}/verification` - Ver pedido
- `/admin/sellers/approve/{id}` - Aprovar seller
- `/admin/sellers/approved` - Atualizar status
- `/admin/sellers/registration/approve` - Aprovar registro

#### Controller (SellerController.php)
```php
public function approve_seller($id) {
    $shop = Shop::findOrFail($id);
    $shop->verification_status = 1;
    $shop->save();
    // Envia email
}
```

### Como Funciona
```
1. Seller registra → verification_status=0
2. Admin vê lista pendentes
3. Admin clica "Aprovar"
4. verification_status=1
5. Email enviado ao seller
6. Seller pode vender
```

---

## ❌ NÃO Implementado - CUSTOMERS (Clientes)

### Situação Atual

Para CUSTOMERS não existe aprovação:

#### Tabela users
```sql
- user_type (customer/seller/admin)
- banned (0=Ativo, 1=Banido)
- email_verified_at
```

**Problemas**:
- ❌ Sem campo approval_status
- ❌ Registro é AUTOMÁTICO
- ❌ Cliente pode comprar imediatamente
- ❌ Sem verificação documentos
- ❌ Sem KYC

#### Controle Atual
Apenas campo `banned` (bloqueio manual reativo).

---

## 🎯 Necessário para B2B

### 1. Adicionar Campos em users
```sql
- approval_status VARCHAR(20) DEFAULT 'pending'
  (pending/approved/rejected/suspended)
- approved_by INT
- approved_at TIMESTAMP
```

### 2. Nova Tabela business_profiles
```sql
- user_id
- company_name
- tax_id (NIF)
- business_type (retalhista/horeca)
- certidao_comercial (PDF)
- nif_document (PDF)
- proof_address (PDF)
- credit_limit
- credit_available
- payment_terms (15/30/60 dias)
```

### 3. Formulário Registro B2B
**Rota**: `/register/business`

**Campos**:
- Dados pessoais (nome, email, telefone)
- Dados empresa (nome, NIF, endereço)
- Upload documentos (certidão, NIF, comprovante)
- Referências (2 fornecedores)

### 4. Workflow Aprovação
```
1. Cliente preenche formulário
   → approval_status='pending'
   → Não pode comprar

2. Admin recebe notificação
   → Email + badge dashboard

3. Admin analisa
   → Vê documentos
   → Verifica NIF online
   → Liga referências

4. Admin decide:
   APROVAR → Define crédito → Email cliente
   REJEITAR → Motivo → Email cliente
   SOLICITAR INFO → Email cliente

5. Cliente aprovado:
   → Recebe email com limite
   → Pode começar a comprar
```

### 5. Interface Admin
**Página**: `/admin/customers/pending`

**Tabs**:
- Pendentes (contador)
- Aprovados
- Rejeitados

**Lista**:
- Nome/Email/Empresa/NIF
- Data registro
- Botões: Ver/Aprovar/Rejeitar

**Modal Detalhes**:
- Dados completos
- PDFs inline
- Form: limite crédito, prazo
- Ações: Aprovar/Rejeitar

### 6. Middleware
```php
EnsureUserApproved:
- Verifica approval_status='approved'
- Se pending → redirect /approval/pending
- Se banned → logout + mensagem
```

Aplicar em: checkout, carrinho, pedidos

### 7. Página Aguardando Aprovação
```
"Cadastro em Análise"
- Status atual
- Prazo (24h úteis)
- Próximos passos
- Contato suporte
```

---

## 📋 Comparação

| Funcionalidade | Sellers | Customers |
|----------------|---------|-----------|
| Campo aprovação | ✅ Sim | ❌ Não |
| Upload docs | ✅ Sim | ❌ Não |
| Aprovação admin | ✅ Sim | ❌ Não |
| Workflow | ✅ Sim | ❌ Não |
| Email | ✅ Sim | ❌ Não |

---

## ⏱️ Implementação: 3-4 Semanas

**Semana 1**: Database + Models
**Semana 2**: Frontend + Upload
**Semana 3**: Admin Interface
**Semana 4**: Middleware + Testing

---

## 🎯 Resposta Direta

**Pergunta**: Sistema de aprovação está operacional?

**Resposta**:

✅ **SELLERS**: SIM, operacional
- Aprovação funciona
- Interface admin completa
- Testado e usado

❌ **CUSTOMERS**: NÃO implementado
- Registro automático
- Sem aprovação
- Qualquer um pode comprar

❌ **B2B**: PRECISA implementar
- Crítico para crédito
- Evita fraude
- Prazo: 3-4 semanas
- Prioridade: 🔥 ALTA

---

**Versão**: 1.0
**Data**: 10 Novembro 2025
**Autor**: Análise Técnica Kulonda
