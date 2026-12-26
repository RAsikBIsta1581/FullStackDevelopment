@extends('layout')

@section('title', 'Register')

@section('content')
  <div class="layout single">
    <main>
      <section>
        <h2>Register</h2>
        @if ($error)
          <p class="error">{{ $error }}</p>
        @endif
        <form method="post" class="form account-form">
          <input type="text" name="username" placeholder="Username" value="{{ $typedUsername }}">
          <input type="password" name="password" placeholder="Password">
          <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
      </section>
    </main>
  </div>
@endsection
