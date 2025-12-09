@extends('layouts.layout')
@push('styles')
    @vite(['resources/css/layoutcss.css'])
@endpush

@section('content')
    <div class="container">
        <div class="grid">
            <div>
                <a href="{{ route('posts.index') }}" role="button" class="secondary">Volver</a>
            </div>
            <div>
                <h1>Ver Publicación</h1>
            </div>
        </div>

        <article>
            <header>
                @if ($post->image_url)
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" style="width: 100%; height: 200px; object-fit: cover;">
                @endif
                <hr>
                <h1>{{ $post->title }}</h1>
                <p>{!! nl2br(e($post->content)) !!}</p>
                <p>Por {{ $post->user->name ?? 'Desconocido' }}</p>
                <p>{{ $post->created_at ? $post->created_at->format('d M, Y') : 'Fecha desconocida' }}</p>
            </header>

            <footer>
                <div class="grid">
                    @auth
                        @if(auth()->user()->isAdmin() || auth()->id() === $post->user_id)
                            <a href="{{ route('posts.edit', $post->id) }}" role="button" class="contrast small">Editar</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="small">Eliminar</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </footer>
        </article>

        <section style="margin-top:2rem;">
            <h3>Comentarios ({{ $post->comments->count() }})</h3>

            @foreach($post->comments as $comment)
                <article>
                    <p>{{ $comment->content }}</p>
                    <small>Por {{ $comment->user->name ?? 'Anónimo' }} el {{ $comment->created_at->format('d M, Y H:i') }}</small>
                    @auth
                        @if(auth()->user()->isAdmin() || auth()->id() === $comment->user_id || auth()->id() === $post->user_id)
                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="outline danger">Eliminar</button>
                            </form>
                        @endif
                    @endauth
                </article>
            @endforeach

            @auth
                <form action="{{ route('comments.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="post_id" value="{{ $post->id }}">
                    <label for="content">Agregar comentario</label>
                    <textarea name="content" id="content" required style="height:100px"></textarea>
                    <button type="submit">Comentar</button>
                </form>
            @else
                <p>Debes <a href="{{ route('login') }}">iniciar sesión</a> para comentar.</p>
            @endauth
        </section>
    </div>
@endsection