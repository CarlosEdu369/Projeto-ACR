<h1>Nova mensagem de contacto</h1>

<p><strong>Nome:</strong> {{ $details['name'] }}</p>
<p><strong>Email:</strong> {{ $details['email'] }}</p>
<p><strong>Assunto:</strong> {{ $details['subject'] }}</p>

<p><strong>Mensagem:</strong></p>
<p>{!! nl2br(e($details['message'])) !!}</p>
