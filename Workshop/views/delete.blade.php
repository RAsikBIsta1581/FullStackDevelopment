@extends('layout')

@section('title', 'Delete resource')

@section('content')
  <div class="layout single">
    <main>
      <section>
        <h2>Delete resource</h2>
        @if ($error)
          <p class="error">{{ $error }}</p>
        @endif
        <p>Are you sure you want to delete <strong>{{ $resource['Title'] }}</strong>?</p>
        <form method="post">
          <button type="submit" class="btn-danger">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>
  </div>
@endsection
