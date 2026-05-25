@component('mail::message')
# Olá, {{ $user->name }}

Seu acesso à Intranet Teksea foi criado com sucesso!

**Login:** {{ $user->email }}  
**Senha:** {{ $password }}

@component('mail::button', ['url' => url('/')])
Acessar Intranet
@endcomponent

Você poderá alterar sua senha após o primeiro acesso.

Obrigado,  
Equipe Teksea
@endcomponent
