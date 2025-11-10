# Relatório: Estado Atual e Evolução para B2B

**Sistema**: Kulonda E-commerce  
**Ambiente**: dev.kulonda.ao  
**Data**: 10 Novembro 2025  
**Objetivo**: Transformação B2C → B2B

---

## 📊 Estado Atual do Sistema

### Base de Dados

#### Produção (app.kulonda.ao)
- Database: u589337713_kulondaDb
- Tabelas: 123
- Produtos: ~800+
- Status: ✅ Operacional

#### Desenvolvimento (dev.kulonda.ao)  
- Database: u298174628_kulondaDb_dev
- Usuários: 11
- Produtos: 559
- Pedidos: 14
- ProxyPay Refs: 7

### Módulos Implementados ✅

| Módulo | Status |
|--------|--------|
| Catálogo Produtos | ✅ Completo |
| Carrinho Compras | ✅ Completo |
| Checkout | ✅ Completo |
| ProxyPay EMIS | ✅ Produção + Sandbox |
| Cash on Delivery | ✅ Ativo |
| Admin Panel | ✅ Completo |
| Multi-idioma (PT/EN) | ✅ Completo |
| Gestão Usuários | ✅ Completo |

### Funcionalidades Parciais ⚠️

| Módulo | Problema |
|--------|----------|
| Email Notifications | Configurado mas não testado |
| SMS Notifications | Não implementado |
| Reviews/Ratings | Não usado |
| Coupons/Vouchers | Não testado |
| Flash Deals | Não testado |

---

## 🎯 B2C Atual vs B2B Alvo

### Modelo Atual (B2C)

**Características**:
- Cliente consumidor final
- Preço único para todos
- Pagamento imediato
- Ticket médio: 5.000-50.000 Kz
- Frequência: Ocasional

**Fluxo**:
```
Cliente → Navega → Carrinho → Checkout → 
Pagamento (ProxyPay/COD) → Entrega casa
```

### Modelo Alvo (B2B)

**Características**:
- Cliente revende (retalhista/restaurante)
- Preços diferenciados por volume
- Pagamento a prazo (15/30/60 dias)
- Ticket médio: 100.000-1.000.000 Kz  
- Frequência: 2-3x por semana

**Fluxo**:
```
Retalhista → Cadastro + KYC → Aprovação → 
Limite crédito → Preços B2B → Pedido → 
Prazo pagamento → Entrega estabelecimento → 
Factura AGT → Cobrança automática
```

---

## 🔄 O Que Falta Implementar

### 1. Gestão de Clientes B2B ❌

**Necessário**:
- Table `businesses` (empresa, NIF, tipo negócio)
- KYC: Upload documentos (certidão comercial, NIF, comprovante)
- Aprovação manual por admin
- Limite de crédito por cliente
- Payment terms (15/30/60 dias)
- Account manager dedicado

### 2. Sistema de Preços B2B ❌

**Necessário**:
- Table `price_lists` (Retalhista, Horeca, Premium)
- Table `price_list_products` (preços por lista)
- Descontos por volume automáticos
- Preços dinâmicos por cliente
- Interface admin para gestão

**Exemplo**:
```
Produto X:
- Preço tabela: 1.000 Kz
- Retalhista pequeno: 900 Kz (-10%)
- Retalhista médio: 850 Kz (-15%)
- Horeca: 950 Kz (-5%)
```

### 3. Sistema de Crédito ❌

**Necessário**:
- Table `credit_transactions`
- Table `invoices` (faturas com vencimento)
- Scoring de crédito (0-100)
- Workflow aprovação pedidos a crédito
- Dashboard crédito para cliente
- Cobrança automática (ProxyPay recorrente)
- Alertas vencimento (D-7, D-3, D-day, D+3)
- Suspensão automática (atraso > 7 dias)

**Fluxo**:
```
1. Cliente pede a prazo
2. Sistema verifica limite disponível
3. Aprova/rejeita automaticamente
4. Cria invoice (due_date)
5. Envia lembretes
6. Cliente paga via ProxyPay
7. Restaura crédito disponível
```

### 4. Documentos Fiscais AGT ❌

**Obrigatório Angola**:
- Integração API AGT (Ministério Finanças)
- Certificado digital da empresa
- Factura com QR Code
- Assinatura digital
- Arquivo 7 anos
- Prazo: Março 2026

**Campos Obrigatórios**:
- NIF emissor/adquirente
- Produtos (descrição, qtd, preço, IVA)
- Número sequencial
- Hash controle
- QR Code

### 5. Logística B2B ❌

**Necessário**:
- Table `delivery_zones` (Luanda, Benguela, etc)
- Table `deliveries` (agendamento, tracking)
- Cálculo frete automático por zona
- Rotas otimizadas (algoritmo TSP)
- Prova de entrega (foto + assinatura)
- App para motoristas (futuro)

### 6. Dashboard B2B Cliente ❌

**Widgets Necessários**:
- Saldo de crédito (gráfico)
- Faturas pendentes (lista)
- Pedidos frequentes (top 10)
- Pedidos recentes (últimos 5)
- Próximas entregas
- Estatísticas (volume, economia)
- Ação rápida: "Repetir último pedido"

### 7. Pedidos Recorrentes ❌

**Necessário**:
- Table `recurring_orders`
- Frequência (daily/weekly/monthly)
- Auto-confirmação ou alerta
- Job diário gera pedidos (cron 6h)
- Notificação WhatsApp antes

**Exemplo**:
```
"Pedido Semanal Bebidas"
- Toda segunda-feira 8h
- 50x CUCA Lata
- 30x Refrigerante 2L
- Auto-confirma: Sim
```

---

## 🛠️ Roadmap de Implementação

### Fase 1: Fundações B2B (4 semanas)

#### Semana 1-2: Clientes + Preços
- [ ] Migration: `businesses` table
- [ ] Migration: price lists (3 tables)
- [ ] Form cadastro B2B + upload docs
- [ ] Admin: Aprovar clientes
- [ ] Admin: Gestão price lists
- [ ] Helper: `getB2BPrice()` function
- [ ] View: Preços diferenciados

**Entregável**: Cadastro B2B funcional

#### Semana 3-4: Crédito Básico  
- [ ] Migration: `invoices`, `credit_transactions`
- [ ] Service: CreditManager
- [ ] Checkout: Opção "a prazo"
- [ ] Workflow: Aprovação automática
- [ ] View: Dashboard crédito
- [ ] Admin: Gestão limites

**Entregável**: Compra a prazo funcional

### Fase 2: Operacional (4 semanas)

#### Semana 5-6: Logística
- [ ] Migration: delivery zones + deliveries
- [ ] Admin: Configurar zonas
- [ ] Checkout: Cálculo frete
- [ ] View: Tracking cliente
- [ ] Integration: Google Maps

**Entregável**: Gestão entregas

#### Semana 7-8: AGT Fiscal
- [ ] Research: Spec AGT Angola
- [ ] Package: AGT client
- [ ] Certificado digital (adquirir)
- [ ] Service: AGTService
- [ ] View: PDF factura + QR
- [ ] Homologação oficial

**Entregável**: Facturas AGT compliant

### Fase 3: Experiência (4 semanas)

#### Semana 9-10: Dashboard B2B
- [ ] View: 7 widgets
- [ ] Controller: BusinessDashboard
- [ ] Queries: Otimizadas + cache
- [ ] API: Endpoints mobile

**Entregável**: Dashboard rico

#### Semana 11-12: Automações
- [ ] Migration: recurring_orders
- [ ] Job: GenerateRecurringOrders
- [ ] Job: SendInvoiceReminders
- [ ] Job: CheckOverdueInvoices
- [ ] Integration: WhatsApp API
- [ ] View: Gestão recorrentes

**Entregável**: 80% automatizado

---

## 📊 Comparativo Detalhado

| Aspecto | B2C Atual | B2B Alvo |
|---------|-----------|----------|
| **Cliente** | Consumidor | Empresa/Negócio |
| **Cadastro** | Opcional | Obrigatório + KYC |
| **Aprovação** | Automática | Manual (admin) |
| **Preços** | Único | Diferenciado |
| **Descontos** | Cupons | Automático volume |
| **Pagamento** | Imediato | Prazo 15/30/60d |
| **Limite** | N/A | 50k-500k Kz |
| **Ticket Médio** | 20k Kz | 300k Kz |
| **Frequência** | Ocasional | Semanal |
| **Documentos** | Nota simples | Factura AGT |
| **Entrega** | Casa | Estabelecimento |
| **Tracking** | Básico | Completo |
| **Suporte** | Ticket | Account Manager |
| **Dashboard** | Genérico | B2B específico |
| **Pedidos** | Manual | Recorrentes |
| **Relatórios** | Básicos | Completos |

---

## 💰 Estimativa de Custos

### Desenvolvimento

| Fase | Duração | Dev-Hours | Custo* |
|------|---------|-----------|--------|
| Fase 1: Fundações | 4 sem | 320h | $8.000 |
| Fase 2: Operacional | 4 sem | 320h | $8.000 |
| Fase 3: Experiência | 4 sem | 240h | $6.000 |
| **Subtotal** | **12 sem** | **880h** | **$22.000** |

*Rate $25/hora dev Angola

### Infraestrutura

| Item | Mensal | Anual |
|------|--------|-------|
| Servidor (upgrade) | $50 | $600 |
| Redis | $15 | $180 |
| S3 Storage | $20 | $240 |
| Monitoring | $25 | $300 |
| **Subtotal** | **$110** | **$1.320** |

### Serviços

| Serviço | Setup | Anual |
|---------|-------|-------|
| AGT Certificado | $500 | $500 |
| WhatsApp API | - | $1.200 |
| Google Maps | - | $600 |
| SMS Gateway | - | $360 |
| **Subtotal** | **$500** | **$2.660** |

### Total Investimento
- **Dev**: $22.000
- **Infra**: $1.320  
- **Serviços**: $2.660
- **TOTAL**: **$25.980**

---

## 📈 ROI Projetado

### Mês 6 (Fim Fase 2)
- Clientes B2B: 30
- Pedidos/mês: 240
- Ticket Médio: 150.000 Kz
- GMV Mensal: 36M Kz ≈ $43k
- Comissão 10%: 3,6M Kz ≈ $4,3k
- **Lucro Mensal**: $1,3k

### Mês 12 (Fim Fase 3)
- Clientes B2B: 100
- Pedidos/mês: 900
- Ticket Médio: 200.000 Kz
- GMV Mensal: 180M Kz ≈ $216k
- Comissão 10%: 18M Kz ≈ $21,6k
- **Lucro Mensal**: $16,6k

**Payback**: 10-12 meses

---

## 🚨 Riscos Identificados

### Críticos ⚠️

1. **PHP CLI vs Web** (8.3 vs 8.2)
   - Não rodar `composer update`
   - Não rodar `php artisan optimize`
   - Solução: Atualizar PHP Web

2. **Sem CI/CD**
   - Deploy manual arriscado
   - Solução: GitHub Actions

3. **Sem Monitoring**
   - Bugs descobertos tarde
   - Solução: Sentry + New Relic

### Médios 🟡

4. **Cache Layer** 
   - Queries lentas
   - Solução: Redis

5. **Storage Local**
   - Não escala
   - Solução: S3-compatible

6. **Sem Testes**
   - Regression bugs
   - Solução: PHPUnit + coverage 60%

---

## ✅ Recomendações Imediatas

### Esta Semana

1. **Backup Completo**
   ```bash
   mysqldump database > backup.sql
   tar -czf files.tar.gz public_html/
   ```

2. **Ambiente Staging**
   - staging.kulonda.ao
   - Clone produção
   - Testes antes deploy

3. **Documentação**
   - ✅ Este relatório
   - [ ] Diagrama ER
   - [ ] API docs

### Este Mês

4. **Testing**
   - Setup PHPUnit
   - Testes críticos (checkout)
   - Coverage > 60%

5. **Monitoring**  
   - Instalar Sentry
   - Alertas configurados
   - Dashboard uptime

6. **CI/CD**
   - GitHub Actions
   - Deploy auto dev
   - Deploy aprovado prod

---

## 📞 Próximos Passos

### 1. Reunião Kick-off

**Agenda**:
- Validar roadmap (30min)
- Priorizar features (30min)
- Definir equipe (20min)
- Sprint planning (40min)

**Entregável**: Sprint 1 definido

### 2. Sprint 1 (2 semanas)

**Features**:
- [ ] Cadastro B2B
- [ ] Aprovação admin
- [ ] Tabela preços
- [ ] Preços frontend

**DoD**:
- Tests passando
- Code review OK
- Deploy dev
- Docs atualizadas

---

## 📝 Conclusão

### Estado: 60% Pronto ✅

**Pontos Fortes**:
- ✅ Core e-commerce sólido
- ✅ ProxyPay integrado
- ✅ Admin completo
- ✅ Multi-idioma

**Gap Principal**:
- ❌ Funcionalidades B2B específicas
- ❌ Sistema crédito
- ❌ AGT fiscal
- ❌ Logística avançada

### Recomendação: GO 🚀

**Viável**: Tecnologia madura, gap claro, ROI positivo

**Ação**: Começar Fase 1 imediatamente

**Timeline**: MVP B2B em 12 semanas

**Investimento**: $26k

**Retorno**: Payback 10-12 meses

---

**Versão**: 1.0  
**Data**: 10 Novembro 2025  
**Autor**: Equipe Técnica Kulonda  
**Repo**: github.com/hjmiguel/b2bkulondaDev
