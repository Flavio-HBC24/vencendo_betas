@extends('layout')

@section('title', 'Aulas')

@section('content')
<h2 class="text-warning text-center mb-5">Nossas Modalidades</h2>
<div class="row g-4">
    <div class="col-md-4"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">🥋</div><h5>Jiu-Jitsu Brasileiro (Gi)</h5><p>Aulas tradicionais com kimono.</p></div></div>
    <div class="col-md-4"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">⚡</div><h5>Jiu-Jitsu No-Gi</h5><p>Treinamento sem kimono, mais dinâmico.</p></div></div>
    <div class="col-md-4"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">👶</div><h5>Jiu-Jitsu Infantil</h5><p>Ensino lúdico e educativo para crianças.</p></div></div>
    <div class="col-md-4"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">🤝</div><h5>Defesa Pessoal</h5><p>Técnicas práticas de autodefesa.</p></div></div>
    <div class="col-md-4"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">🏋️‍♂️</div><h5>Condicionamento</h5><p>Preparação física voltada para lutadores.</p></div></div>
    <div class="col-md-4"><div class="card bg-dark text-white p-3 text-center"><div class="display-5">🧘‍♂️</div><h5>Mobilidade e Recuperação</h5><p>Aulas focadas em alongamento e recuperação muscular.</p></div></div>
</div>

<div class="text-center my-5">
    <blockquote class="blockquote">
        <em>"Comecei a treinar Jiu-Jitsu na GF Team Arena e minha vida mudou. Me sinto mais confiante, saudável e parte de uma família." — Aluno Satisfeito</em>
    </blockquote>
</div>

<div class="text-center">
    <a href="#" class="btn btn-warning btn-lg">Quero fazer uma aula experimental gratuita</a>
</div>
@endsection
