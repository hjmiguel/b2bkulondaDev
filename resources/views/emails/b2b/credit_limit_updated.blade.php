<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #17a2b8; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 30px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        .button { background: #17a2b8; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .info-box { background: #d1ecf1; border-left: 4px solid #17a2b8; padding: 20px; margin: 15px 0; }
        .comparison { display: flex; justify-content: space-around; text-align: center; margin: 20px 0; }
        .comparison div { background: white; padding: 15px; border-radius: 5px; flex: 1; margin: 0 10px; }
        .old-value { color: #dc3545; text-decoration: line-through; }
        .new-value { color: #28a745; font-weight: bold; font-size: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Limite de Crédito Atualizado</h1>
        </div>
        <div class="content">
            <p>Olá <strong>{{ $user->name }}</strong>,</p>
            
            <div class="info-box">
                <p>O limite de crédito da empresa <strong>{{ $businessProfile->company_name }}</strong> foi atualizado.</p>
            </div>
            
            <div class="comparison">
                <div>
                    <p><strong>Limite Anterior</strong></p>
                    <p class="old-value">{{ number_format($oldCreditLimit, 2, ,, .) }} Kz</p>
                </div>
                <div>
                    <p><strong>Novo Limite</strong></p>
                    <p class="new-value">{{ number_format($newCreditLimit, 2, ,, .) }} Kz</p>
                </div>
            </div>
            
            @if($newCreditLimit > $oldCreditLimit)
                <p style="color: #28a745; font-weight: bold; text-align: center;">
                    🎉 Parabéns! Seu limite foi aumentado em {{ number_format($newCreditLimit - $oldCreditLimit, 2, ,, .) }} Kz
                </p>
                <p>Este aumento reflete o excelente histórico de pagamentos da sua empresa. Continue assim!</p>
            @else
                <p style="color: #dc3545; text-align: center;">
                    O seu limite foi ajustado. Para mais informações, entre em contato com nossa equipe.
                </p>
            @endif
            
            <h3>Informações da Conta:</h3>
            <ul>
                <li><strong>Empresa:</strong> {{ $businessProfile->company_name }}</li>
                <li><strong>NIF:</strong> {{ $businessProfile->tax_id }}</li>
                <li><strong>Crédito Disponível:</strong> {{ number_format($businessProfile->credit_available, 2, ,, .) }} Kz</li>
                <li><strong>Crédito Utilizado:</strong> {{ number_format($newCreditLimit - $businessProfile->credit_available, 2, ,, .) }} Kz</li>
            </ul>
            
            <p style="margin-top: 30px; text-align: center;">
                <a href="https://dev.kulonda.ao/account/credit" class="button">Ver Extrato de Crédito</a>
            </p>
        </div>
        <div class="footer">
            <p>© 2025 Kulonda. Todos os direitos reservados.</p>
            <p>Atualização aplicada em: {{ date(d/m/Y H:i) }}</p>
        </div>
    </div>
</body>
</html>
