@extends('layouts.app')

@section('title', 'Вдъхновяващи истории')
@section('meta_title', 'Вдъхновяващи истории и приказки с поука | MindBloom')
@section('meta_description', 'Терапевтични приказки с поука за деца и възрастни — истории за смелост, доброта и самоосъзнаване. Четете вдъхновяващи приказки от MindBloom.')

@section('content')
  <div class="mad-breadcrumb with-bg-img with-overlay" style="background-image:url('{{ asset('images/1920x512_bg4.jpg') }}'); background-position:15% center;">
    <div class="container wide">
      <h1 class="mad-page-title">Вдъхновяващи истории</h1>
      <h2 class="mad-page-subtitle">Терапевтични приказки с поука за деца и възрастни</h2>
      <nav class="mad-breadcrumb-path">
        <span><a href="{{ route('home') }}" class="mad-link">Начало</a></span> / <span>Вдъхновяващи истории</span>
      </nav>
    </div>
  </div>

  <div class="mad-content no-pd">
    <div class="container-fluid">
      <div class="mad-section" style="padding-bottom:0;">
        <div class="row justify-content-center">
          <div class="col-lg-8 mad-text-medium text-center">
            <p>Тези истории са част от <a href="{{ route('fairy-tale-therapy') }}">терапията с приказки</a>, с която
              работим в MindBloom — за възрастни и за родители, които искат да говорят с децата си за чувствата.</p>
          </div>
        </div>
      </div>
      <div class="mad-section">
        <div class="mad-icon-boxes grid-type compact item-col-5">
          @foreach ($categories as $category)
            <div class="mad-col">
              <a href="{{ route('blog.category', $category) }}" class="mad-icon-box">
                <div class="mad-icon-box-content">
                  <h6 class="mad-icon-box-title">{{ $category->name }}</h6>
                  <p>{{ $category->posts_count }} {{ $category->posts_count == 1 ? 'история' : 'истории' }}</p>
                  <div class="mad-text-link">Разгледай</div>
                </div>
              </a>
            </div>
          @endforeach
        </div>

        @if ($categories->isEmpty())
          <p class="text-center">Все още няма създадени категории.</p>
        @endif
      </div>

      @if ($categories->sum('posts_count') > 0)
        <div class="mad-section">
          <div class="container">
            <h2 class="mad-title content-element-4">Всички истории</h2>
            <div class="row">
              @foreach ($categories as $category)
                @continue($category->posts->isEmpty())
                <div class="col-md-6 col-lg-4 content-element-4">
                  <h3 class="mad-widget-title"><a href="{{ route('blog.category', $category) }}">{{ $category->name }}</a></h3>
                  <ul class="mad-vr-list">
                    @foreach ($category->posts as $categoryPost)
                      <li><a href="{{ route('blog.show', [$category, $categoryPost]) }}">{{ $categoryPost->title }}</a></li>
                    @endforeach
                  </ul>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection
