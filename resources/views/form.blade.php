@extends('layouts.app')

@section('title', isset($task) ? 'Edit task' : 'Add task')

@section('content')
    <form method="POST" action="{{ isset($task) ? route('tasks.update', ['task' => $task->id]) : route('tasks.store') }}">
        @csrf
        {{-- W Laravel, @csrf to dyrektywa Blade, która generuje pole ukrytej 
            formy CSRF (Cross-Site Request Forgery) w widokach. CSRF to rodzaj 
            ataku, w którym zaatakujący próbuje wymusić na użytkowniku wykonanie 
            niechcianego działania na witrynie, na którą jest zalogowany.
            Dyrektywa @csrf wstawia token CSRF do formularza, co jest istotne dla 
            zabezpieczenia przed atakami CSRF. Token ten jest generowany dynamicznie 
            przez Laravel i jest unikalny dla każdej sesji użytkownika. 
            Kiedy użytkownik wysyła formularz, token ten jest sprawdzany, 
            aby upewnić się, że żądanie pochodzi z prawidłowej witryny. --}}
        @isset($task)
            @method('PUT')
        @endisset
            <div class="mb-4">
                <label for="title">
                    Title
                </label>
                <input type="text" name="title" id="title" 
                    @class(['border-red-500' => $errors->has('title')])
                    {{--Można linijkę wyżej zaoisać tak: class="@error('title') border-red-500 @enderror border" --}}
                    value="{{ $task->title ?? old('title')}}">
                @error('title')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="description">Description</label>
                <textarea name="description" id="description" cols="30" 
                    rows="5" @class(['border-red-500' => $errors->has('title')])
                    >{{$task->description ?? old('description')}}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="long_description">Long description</label>
                <textarea name="long_description" id="long_description" cols="30" 
                    rows="10" @class(['border-red-500' => $errors->has('title')])
                    >{{$task->long_description ?? old('long_description')}}</textarea>
                @error('long_description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn">
                    @isset($task)
                        Update Task
                    @else
                        Add Task
                    @endisset 
                </button>
                @isset($task)
                    <a href="{{route('tasks.show', ['task' => $task->id])}}" class="btn">Back</a>
                @else
                    <a href="{{route('tasks.index')}}" class="btn">Back</a>
                @endisset
            </div>
    </form>
@endsection