@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 bg-dark text-white p-4 vh-100">
            <h3 class="mb-4">Painel Admin</h3>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="#alunos" class="nav-link text-white">👨‍🎓 Alunos</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="#agenda" class="nav-link text-white">📅 Agenda</a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 p-4">
            <h2 class="mb-4">Bem-vindo, Administrador 👋</h2>

            <!-- Alunos -->
            <div id="alunos" class="mb-5">
                <h4 class="mb-3">Lista de Alunos Cadastrados</h4>
                <table class="table table-striped shadow">
                    <thead class="table-dark">
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Endereço</th>
                            <th>Data de Nascimento</th>
                            <th>Tipo Sanguíneo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alunos as $aluno)
                        <tr>
                            <td>{{ $aluno->name }}</td>
                            <td>{{ $aluno->email }}</td>
                            <td>{{ $aluno->telefone }}</td>
                            <td>{{ $aluno->endereco }}</td>
                            <td>{{ $aluno->data_nascimento }}</td>
                            <td>{{ $aluno->tipo_sanguineo }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Agenda -->
            <div id="agenda">
                <h4 class="mb-3">Agenda de Eventos & Aulas</h4>
                
                    @csrf
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" name="titulo" id="titulo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="data" class="form-label">Data</label>
                        <input type="date" name="data" id="data" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea name="descricao" id="descricao" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">➕ Adicionar Evento</button>
               

                <h5>Próximos Eventos</h5>
                <ul class="list-group">
                    @foreach($eventos as $evento)
                    <li class="list-group-item shadow-sm">
                        <strong>{{ $evento->titulo }}</strong>  
                        <span class="text-muted">({{ $evento->data }})</span>  
                        <p>{{ $evento->descricao }}</p>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

