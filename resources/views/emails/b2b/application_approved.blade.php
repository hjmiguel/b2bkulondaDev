<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #28a745; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 30px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        .button { background: #28a745; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .success-box { background: #d4edda; border-left: 4px solid #28a745; padding: 20px; margin: 15px 0; }
        .credit-info { background: white; border: 2px solid #28a745; padding: 20px; margin: 20px 0; text-align: center; }
        .credit-info h2 { color: #28a745; margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Cadastro Aprovado!</h1>
        </div>
        <div class="content">
            <div class="success-box">
                <h2>Parabéns, {{ $user->name }}!</h2>
                <p><strong>O seu cadastro B2B foi aprovado com sucesso!</strong></p>
            </div>
            
            <p>A empresa <strong>{{ $businessProfile->company_name }}</strong> está agora autorizada a realizar compras no atacado na plataforma Kulonda.</p>
            
            <div class="credit-info">
                <h2>Limite de Crédito Aprovado</h2>
                <p style="font-size: 32px; font-weight: bold; color: #28a745; margin: 10px 0;">
                    {{ number_format($creditLimit, 2, ,, .) }} Kz
                </p>
                <p><strong>Prazo de Pagamento:</strong> {{ $paymentTerms }} dias</p>
            </div>
            
            <h3>O que você pode fazer agora:</h3>
            <ul>
                <li>✓ Fazer pedidos com preços de atacado</li>
                <li>✓ Comprar a crédito até o limite aprovado</li>
                <li>✓ Pagar em {{ $paymentTerms }} dias</li>
                <li>✓ Acesso a produtos exclusivos B2B</li>
            </ul>
            
            <p><strong>Informações da Conta:</strong></p>
            <ul>
                <li><strong>Empresa:</strong> {{ $businessProfile->company_name }}</li>
                <li><strong>NIF:</strong> {{ $businessProfile->tax_id }}</li>
                <li><strong>Crédito Disponível:</strong> {{ number_format($creditLimit, 2, ,, .) }} Kz</li>
                <li><strong>Prazo:</strong> {{ $paymentTerms }} dias</li>
            </ul>
            
            <p style="margin-top: 30px; text-align: center;">
                <a href="https://dev.kulonda.ao/login" class="button">Começar a Comprar Agora</a>
            </p>
            
            <p style="margin-top: 20px; font-size: 12px;">
                <strong>Nota:</strong> O limite de crédito é renovável após o pagamento de cada fatura. 
                Mantenha seus pagamentos em dia para preservar o seu crédito.
            </p>
        </div>
        <div class="footer">
            <p>© 2025 Kulonda. Todos os direitos reservados.</p>
            <p>Suporte: suporte@kulonda.ao | WhatsApp: +244 XXX XXX XXX</p>
        </div>
    </div>
</body>
</html>
