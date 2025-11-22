@extends('layouts.app')

@section('title', 'Hello Im a blade template')


@section('content')
    <nav class="mb-4">
        <a href="{{route('tasks.create')}}" 
            class="link">Add Task!</a>
    </nav>
    <!-- //@if (count($tasks)) -->
    @forelse ($tasks as $task)
        <div> 
            <a href="{{ route('tasks.show', ['task' => $task->id]) }}"
                @class(["link", 'line-through'=> $task->completed])
                >{{ $task->title}}</a>
            <!-- Odnosimy się do routa o zdefiniowane nazwie ‘tasks.show’, przekzując do funkcji zmienną ‘id’: -->
            <!-- Route::get('/tasks/{id}', function($id) use ($tasks) -->
        </div>
    @empty
        <div> There are no tasks!</div>
    @endforelse
    <!-- @endif -->

    @if ($tasks->count())
        <nav class="mt-4">
            {{$tasks->links()}}
        </nav>
    @endif
@endsection