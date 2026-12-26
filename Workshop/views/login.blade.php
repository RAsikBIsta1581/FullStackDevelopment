@extends('layout')

@section('title', 'Login')

@section('content')
  <div class="layout single">
    <main>
      <section>
        <h2>Login</h2>
        @if ($error)
          <p class="error">{{ $error }}</p>
        @endif
        <form method="post" class="form account-form">
          <input type="text" name="username" placeholder="Username" value="{{ $typedUsername }}">
          <input type="password" name="password" placeholder="Password">
          <button type="submit">Login</button>
        </form>
        <p>No account? <a href="register.php">Register</a></p>
      </section>
    </main>
  </div>
@endsection
