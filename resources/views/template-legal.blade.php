{{--
  Template Name: Legal
--}}

@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    <div class="legal-page">
      <div class="site-container">
        <div class="legal-heading">
          <p class="legal-eyebrow">Lipovačka Oaza / Informacije</p>
          <h1>{{ get_the_title() }}</h1>
          <div class="legal-divider"></div>
        </div>

        <article class="legal-content legal-card">
          @php(the_content())
        </article>
      </div>
    </div>
  @endwhile
@endsection
