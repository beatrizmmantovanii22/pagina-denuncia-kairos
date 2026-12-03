<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nova denúncia</title>
</head>

<body>

<h2>Nova denúncia recebida</h2>

<p>
    <strong>Tipo:</strong>
    {{ $denuncia->identidade === 'anonimo' ? 'Anônima' : 'Identificada' }}
</p>

@if($denuncia->nome)
    <p>
        <strong>Nome:</strong>
        {{ $denuncia->nome }}
    </p>
@endif

@if($denuncia->email)
    <p>
        <strong>E-mail:</strong>
        {{ $denuncia->email }}
    </p>
@endif

@if($denuncia->telefone)
    <p>
        <strong>Telefone:</strong>
        {{ $denuncia->telefone }}
    </p>
@endif

@if($denuncia->unidade)
    <p>
        <strong>Unidade:</strong>
        {{ $denuncia->unidade }}
    </p>
@endif

@if($denuncia->perfil)
    <p>
        <strong>Relação com a Kairós:</strong>
        {{ $denuncia->perfil }}
    </p>
@endif

<p>
    <strong>Categorias:</strong>
    {{ implode(', ', json_decode($denuncia->categorias, true)) }}
</p>

@if($denuncia->outra_categoria)
    <p>
        <strong>Outra categoria:</strong>
        {{ $denuncia->outra_categoria }}
    </p>
@endif

<hr>

<h3>Descrição da denúncia</h3>

<p>
    {{ $denuncia->descricao }}
</p>

</body>
</html>