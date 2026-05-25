<h2>Novo contato recebido pelo site</h2>

<p><strong>Nome:</strong> {{ $name }}</p>
<p><strong>E-mail:</strong> {{ $email }}</p>
<p><strong>Telefone:</strong> {{ $phone }}</p>
<p><strong>Assunto:</strong> {{ $subject }}</p>

<hr>
<p><strong>Mensagem:</strong></p>
<p>{{ $bodyMessage }}</p>

<hr>
<p style="font-size: 12px; color: #777;">Enviado em {{ now()->format('d/m/Y H:i') }}</p>
