<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #dc3545; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 30px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        .button { background: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .warning-box { background: #f8d7da; border-left: 4px solid #dc3545; padding: 20px; margin: 15px 0; }
        .info-box { background: white; border-left: 4px solid #007bff; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Cadastro B2B</h1>
        </div>
        <div class="content">
            <h2>Atualização sobre o seu Cadastro</h2>
            
            <p>Olá <strong>{{ $user->name }}</strong>,</p>
            
            <div class="warning-box">
                <p>Após análise cuidadosa da documentação enviada para <strong>{{ $businessProfile->company_name }}</strong>, 
                identificamos que são necessárias algumas correções ou informações adicionais.</p>
            </div>
            
            <div class="info-box">
                <h3>Motivo:</h3>
                <p>{{ $reason }}</p>
            </div>
            
            <h3>O que fazer agora:</h3>
            <ul>
                <li>Revise o motivo indicado acima</li>
                <li>Prepare a documentação adicional ou correções necessárias</li>
                <li>Entre em contato com nosso suporte para reenviar os documentos</li>
            </ul>
            
            <p>Nossa equipe está pronta para ajudá-lo a completar o processo de cadastro.</p>
            
            <p style="margin-top: 30px; text-align: center;">
                <a href="https://dev.kulonda.ao/contato" class="button">Falar com Suporte</a>
            </p>
        </div>
        <div class="footer">
            <p>© 2025 Kulonda. Todos os direitos reservados.</p>
            <p>Suporte: suporte@kulonda.ao | WhatsApp: +244 XXX XXX XXX</p>
        </div>
    </div>
</body>
</html>
