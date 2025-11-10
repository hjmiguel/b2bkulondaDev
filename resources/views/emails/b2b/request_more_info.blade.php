<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #ffc107; color: #333; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 30px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        .button { background: #ffc107; color: #333; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold; }
        .alert-box { background: #fff3cd; border-left: 4px solid #ffc107; padding: 20px; margin: 15px 0; }
        .message-box { background: white; border: 1px solid #ddd; padding: 20px; margin: 20px 0; font-style: italic; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠ Informação Adicional Necessária</h1>
        </div>
        <div class="content">
            <p>Olá <strong>{{ $user->name }}</strong>,</p>
            
            <div class="alert-box">
                <p>Estamos revisando o cadastro B2B de <strong>{{ $businessProfile->company_name }}</strong> 
                e precisamos de algumas informações adicionais para dar continuidade ao processo.</p>
            </div>
            
            <div class="message-box">
                <h3>Mensagem da Equipe:</h3>
                <p>{{ $message }}</p>
            </div>
            
            <h3>O que fazer:</h3>
            <ul>
                <li>Prepare os documentos ou informações solicitadas acima</li>
                <li>Responda a este email ou entre em contato com nossa equipe</li>
                <li>Envie as informações solicitadas o mais breve possível</li>
            </ul>
            
            <p>Após receber as informações, continuaremos com a análise do seu cadastro.</p>
            
            <p style="margin-top: 30px; text-align: center;">
                <a href="mailto:suporte@kulonda.ao?subject=Info Adicional - {{ $businessProfile->tax_id }}" class="button">
                    Responder por Email
                </a>
            </p>
            
            <p style="text-align: center; margin-top: 15px;">
                Ou entre em contato via WhatsApp: +244 XXX XXX XXX
            </p>
        </div>
        <div class="footer">
            <p>© 2025 Kulonda. Todos os direitos reservados.</p>
            <p>Referência do Cadastro: {{ $businessProfile->tax_id }}</p>
        </div>
    </div>
</body>
</html>
