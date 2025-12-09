@extends('layouts.layout')
@push('styles')
    @vite(['resources/css/layoutcss.css'])
@endpush

@section('content')
    <div class="container">
        <h1>Usuarios</h1>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('users.updateRole', $u->id) }}" method="POST">
                                        @csrf
                                        <select name="role_id" onchange="this.form.submit()">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" @if($u->role && $u->role->id == $role->id) selected @endif>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @else
                                    {{ $u->role->name ?? '—' }}
                                @endif
                            @else
                                {{ $u->role->name ?? '—' }}
                            @endauth
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
