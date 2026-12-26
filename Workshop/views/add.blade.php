@extends('layout')

@section('title', 'Add resource')

@section('content')
  <div class="layout single">
    <main>
      <section>
        <h2>Add a resource</h2>
        @include('partials.resource-form')
      </section>
    </main>
  </div>
@endsection
