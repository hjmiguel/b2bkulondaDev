<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f57224; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 30px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        .button { background: #f57224; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .info-box { background: white; border-left: 4px solid #f57224; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kulonda B2B</h1>
        </div>
        <div class="content">
            <h2>Cadastro Recebido com Sucesso!</h2>
            
            <p>Olá <strong>{{ $user->name }}</strong>,</p>
            
            <p>Recebemos o seu pedido de cadastro B2B para <strong>{{ $businessProfile->company_name }}</strong>.</p>
            
            <div class="info-box">
                <h3>Próximos Passos:</h3>
                <ul>
                    <li>Nossa equipe irá revisar os documentos enviados</li>
                    <li>Verificaremos as informações da empresa (NIF: {{ $businessProfile->tax_id }})</li>
                    <li>Você receberá uma resposta em até 24-48 horas úteis</li>
                </ul>
            </div>
            
            <p><strong>Dados do Cadastro:</strong></p>
            <ul>
                <li><strong>Empresa:</strong> {{ $businessProfile->company_name }}</li>
                <li><strong>NIF:</strong> {{ $businessProfile->tax_id }}</li>
                <li><strong>Email:</strong> {{ $user->email }}</li>
                <li><strong>Telefone:</strong> {{ $user->phone }}</li>
            </ul>
            
            <p>Obrigado por escolher a Kulonda como seu parceiro de negócios!</p>
            
            <p style="margin-top: 30px;">
                <a href="https://dev.kulonda.ao/login" class="button">Acessar Minha Conta</a>
            </p>
        </div>
        <div class="footer">
            <p>© 2025 Kulonda. Todos os direitos reservados.</p>
            <p>Este é um email automático, por favor não responda.</p>
        </div>
    </div>
</body>
</html>
