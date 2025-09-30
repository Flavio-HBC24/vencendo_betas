@extends('layout')

@section('title', 'Sobre')

@section('content')
<div class="row align-items-center py-5">
    <div class="col-md-6">
        <h2 class="text-warning mb-4">Nossa Filosofia</h2>
        <p>Na GF Team Arena, cada treino é uma oportunidade para crescimento pessoal e fortalecimento dos laços sociais. Nossa academia oferece um ambiente seguro, organizado e limpo, ideal para praticantes de todos os níveis.</p>
        <p>Com mais de uma década de experiência, nossa equipe de professores faixas pretas está comprometida em proporcionar o melhor ensino de Jiu-Jitsu brasileiro.</p>
        <p>Nossos valores incluem:</p>
        <ul>
            <li>Respeito e disciplina</li>
            <li>Desenvolvimento técnico constante</li>
            <li>Ambiente familiar e acolhedor</li>
            <li>Compromisso com a excelência</li>
        </ul>
    </div>
    <div class="col-md-6 text-center">
        <div class="bg-warning text-dark rounded p-5 fw-bold">🥋 JIU-JITSU BRASILEIRO</div>
    </div>
</div>

<h3 class="text-center text-warning my-5">Nossa Equipe</h3>
<div class="row g-4">
    <div class="col-md-3"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">🥇</div><h5>Professor Principal</h5><p>Faixa preta 2º grau com mais de 14 anos de jornada no Jiu-Jitsu.</p></div></div>
    <div class="col-md-3"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">🏆</div><h5>Professor Assistente</h5><p>Faixa preta com mais de 11 anos de tatame.</p></div></div>
    <div class="col-md-3"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">🎯</div><h5>Mentor da Academia</h5><p>Faixa preta com mais de 11 anos e mentor da academia.</p></div></div>
    <div class="col-md-3"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">🌟</div><h5>Auxiliar de Treino</h5><p>Faixa roxa auxiliar de treino.</p></div></div>
</div>
@endsection
