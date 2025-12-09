@extends('layouts.layout')
@push('styles')
    @vite(['resources/css/layoutcss.css'])
@endpush

@section('content')
    <div class="container">
        <h1>Todos los comentarios</h1>

        @if($comments->isEmpty())
            <p>No hay comentarios.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Contenido</th>
                        <th>Publicación</th>
                        <th>Autor</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comments as $comment)
                        <tr>
                            <td>{{ Str::limit($comment->content, 120) }}</td>
                            <td>
                                @if($comment->post)
                                    <a href="{{ route('posts.show', $comment->post->id) }}">{{ $comment->post->title }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $comment->user->name ?? 'Anónimo' }}</td>
                            <td>{{ $comment->created_at->format('d M, Y H:i') }}</td>
                            <td>
                                @auth
                                    @if(auth()->user()->isAdmin() || auth()->id() === $comment->user_id || ( $comment->post && auth()->id() === $comment->post->user_id))
                                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="outline danger">Eliminar</button>
                                        </form>
                                    @endif
                                @endauth
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
