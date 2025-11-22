@extends('layouts.app')

@section('content')
    @include('form')
@endsection


{{-- Do 37 odcinka
    @extends('layouts.app')

    @section('title', 'Add task')

    @section('styles')
    <style>
        .error-message {
            color: red;
            font-size: 0.8rem;
        }
    </style>
    @endsection

    @section('content')
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            {{-- W Laravel, @csrf to dyrektywa Blade, która generuje pole ukrytej 
                formy CSRF (Cross-Site Request Forgery) w widokach. CSRF to rodzaj 
                ataku, w którym zaatakujący próbuje wymusić na użytkowniku wykonanie 
                niechcianego działania na witrynie, na którą jest zalogowany.
                Dyrektywa @csrf wstawia token CSRF do formularza, co jest istotne dla 
                zabezpieczenia przed atakami CSRF. Token ten jest generowany dynamicznie 
                przez Laravel i jest unikalny dla każdej sesji użytkownika. 
                Kiedy użytkownik wysyła formularz, token ten jest sprawdzany, 
                aby upewnić się, że żądanie pochodzi z prawidłowej witryny. -}}
                <div>
                    <label for="title">
                        Title
                    </label>
                    <input type="text" name="title" id="title" value="{{old('title')}}">
                    @error('title')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="description">Description</label>
                    <textarea name="description" id="description" cols="30" rows="5">{{old('description')}}</textarea>
                    @error('description')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="long_description">Long description</label>
                    <textarea name="long_description" id="long_description" cols="30" rows="10">{{old('long_description')}}</textarea>
                    @error('long_description')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit">Add Task</button>
                </div>
        </form>
    @endsection--}}