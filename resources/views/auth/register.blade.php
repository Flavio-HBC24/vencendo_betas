@extends('layout')


@section('content')
<div class="container mt-4">
   <h2>Registrar Usuário</h2>
   <form method="POST" action="{{ route('register') }}">
       @csrf


       <div class="form-group">
           <label for="name">Nome Completo</label>
           <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>
       </div>


       <div class="form-group">
           <label for="cpf">CPF(somente digitos)</label>
          <input id="cpf" type="text" inputmode="numeric" pattern="\d{11}" class="form-control" name="cpf" value="{{ old('cpf') }}" required>
       </div>


       <div class="form-group">
           <label for="data_nascimento">Data de Nascimento</label>
           <input id="data_nascimento" type="date" class="form-control" name="data_nascimento" value="{{ old('data_nascimento') }}" required>
       </div>


       <div class="form-group">
           <label for="tipo_sanguineo">Tipo Sanguíneo</label>
           <select name="tipo_sanguineo" id="tipo_sanguineo" class="form-control" required>
               <option value="">Selecione...</option>
               <option value="A+">A+</option>
               <option value="A-">A-</option>
               <option value="B+">B+</option>
               <option value="AB+">AB+</option>
               <option value="AB-">AB-</option>
               <option value="O+">O+</option>
               <option value="O-">O-</option>
           </select>
       </div>


       <div class="form-group">
           <label for="responsavel">Responsável (se houver)</label>
           <input id="responsavel" type="text"  class="form-control" name="responsavel" value="{{ old('responsavel') }}">
       </div>


       <div class="form-group">
           <label for="endereco">Endereço</label>
           <input id="endereco" type="text" class="form-control" name="endereco" value="{{ old('endereco') }}" required>
       </div>


       <div class="form-group">
           <label for="telefone">Telefone(somente numeros e sem espaço)</label>
           <input id="telefone" type="numeric" pattern="[0-9]{11}" class="form-control" name="telefone" value="{{ old('telefone') }}" required>
       </div>


       <div class="form-group">
           <label for="email">E-mail</label>
           <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>
       </div>


       <div class="form-group">
           <label for="password">Senha(mínimo 8 caracteres)</label>
           <input id="password" type="password" class="form-control" name="password" required>
       </div>


       <div class="form-group">
           <label for="password_confirmation">Confirmar Senha</label>
           <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required>
       </div>


       @if ($errors->any())
   <div class="alert alert-danger">
       <ul class="mb-0">
           @foreach ($errors->all() as $error)
               <li>{{ $error }}</li>
           @endforeach
       </ul>
   </div>
@endif




       <button type="submit" class="btn btn-primary mt-3">
           Registrar
       </button>
   </form>
</div>
@endsection


