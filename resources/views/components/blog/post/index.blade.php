<div>
  @foreach ($post as $p)
      <div class="card">
        <h3>{{ $p->title }}</h3>
        <a href="{{ route('blog.show'), $p }}">Go</a>
        <p>{{ $p->description }}</p>
      </div>
  @endforeach

  {{ $posts->link() }}
</div>
