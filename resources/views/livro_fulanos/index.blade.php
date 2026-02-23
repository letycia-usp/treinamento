@extends('main')
@section('content')
        @forelse($livrofulanos as $livro)
                @include('livro_fulanos.partials.fields')
                <br>
        @empty
                Não há livros cadastrados nesse sistema ainda!
@endforelse
@endsection