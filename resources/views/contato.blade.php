@extends('layout')

@section('title', 'Contato')

@section('content')
<h2 class="text-warning text-center mb-4">Fale Conosco</h2>
<p class="text-center">Estamos localizados em um ponto de fácil acesso, com estacionamento amplo e ambiente seguro.</p>

<div class="row justify-content-center my-5">
    <div class="col-md-6">
        <ul class="list-group">
            <li class="list-group-item bg-dark text-white"><strong>Endereço:</strong> Rua Exemplo, 123 - Bairro, Cidade - MG</li>
            <li class="list-group-item bg-dark text-white"><strong>WhatsApp:</strong> <a href="https://wa.me/5535999999999" target="_blank" class="text-warning">(35) 99999-9999</a></li>
            <li class="list-group-item bg-dark text-white"><strong>Instagram:</strong> <a href="https://instagram.com/gfteamarena" target="_blank" class="text-warning">@gfteamarena</a></li>
            <li class="list-group-item bg-dark text-white"><strong>E-mail:</strong> contato@gfteamarena.com.br</li>
        </ul>
    </div>
</div>

<h3 class="text-warning text-center mt-5">Horários de Funcionamento</h3>
<ul class="list-group list-group-flush text-center mt-3">
    <li class="list-group-item bg-dark text-white">Segunda a Sexta: 7h às 22h</li>
    <li class="list-group-item bg-dark text-white">Sábado: 8h às 12h</li>
    <li class="list-group-item bg-dark text-white">Domingo: Fechado</li>
</ul>
@endsection
