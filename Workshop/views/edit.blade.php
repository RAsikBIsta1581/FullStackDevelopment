@extends('layout')

@section('title', 'Edit resource')

@section('content')
  <div class="layout single">
    <main>
      <section>
        <h2>Edit resource</h2>
        @if ($resource['ThumbnailFile'])
          <p>Current image:</p>
          <img class="current-image" src="uploads/{{ $resource['ThumbnailFile'] }}"
               alt="{{ $resource['Title'] }}">
        @endif
        @include('partials.resource-form')
      </section>
    </main>
  </div>
@endsection
