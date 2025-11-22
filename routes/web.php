<?php

use App\Models\Task;
use App\Http\Requests\TaskRequest;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*///

Route::get('/', function(){
    return redirect()->route('tasks.index');
});

Route::get('/tasks', function () /*Do 29: use ($tasks) */{
    
    return view('index', [
        /* Do 29: 'tasks' => $tasks */

        //'tasks'=> App\Models\Task::all() 
        // Pobiera wszyskie rekordy, ale to nie najlepsza medota.

        'tasks'=> Task::latest()->paginate(10)
        // Pobiera wszyskie rekordy, to jest lepsza metoda. Pobieramy wszystkie
        // rekordy z bazy danych (get) posortowane od najnowszego.
    ]);
})->name('tasks.index');

Route::view('/tasks/create', 'create')
    ->name('tasks.create');


Route::get('/tasks/{task}/edit', function(Task $task) {
    return view('edit', [
        'task'=> $task,
        ]);
})->name('tasks.edit');

Route::get('/tasks/{task}', function(Task $task) {
    return view('show', [
        'task'=> $task,
        ]);
})->name('tasks.show');

Route::post('/tasks', function(TaskRequest $request) {
    // Wymaga dodania w Models\Task.php: protected $fillable = ['title', 'description','long_description'];
    $task = Task::create($request->validated());

    return redirect()->route('tasks.show', ['task' => $task->id])
        ->with('success','Task created successfully');
        //Przekierowanie wraz z zmienną sasyjną o nazwie 'success' i wartości 'Task ...'
})->name('tasks.store');

Route::put('/tasks/{task}', function(Task $task, TaskRequest $request) {
    // Wymaga dodania w Models\Task.php: protected $fillable = ['title', 'description','long_description'];
    $task->update($request->validated());

    return redirect()->route('tasks.show', ['task' => $task->id])
        ->with('success','Task updated successfully');
        //Przekierowanie wraz z zmienną sasyjną o nazwie 'success' i wartości 'Task ...'
})->name('tasks.update');

Route::delete('/tasks/{task}', function(Task $task,){
    $task->delete();

    return redirect()->route('tasks.index')
        ->with('success','Task deleted success');
})->name('tasks.destroy');

Route::put('tasks/{task}/toggle-complete', function(Task $task) {
    $task->toggleComplete();
    return redirect()->back()->with('success','Task updated successfully!');
})->name('tasks.toggle-complete');
/* Do 29 odcinka klasa 'Task'
class Task{
    public function __construct(
        public int $id,
        public string $title,
        public string $desctription,
        public ?string $long_desctription,
        public bool $completed,
        public string $created_at,
        public string $updated_at
    ){

    }
}

$tasks = [
    new Task(
        1,
        'Buy groceries',
        'Task 1 desctription',
        'Task 1 long desctription',
        false,
        '2023-03-01 12:00:00',
        '2023-03-01 12:00:00',
    ),
    new Task(
        2,
        'Sell old stuff',
        'Task 2 desctription',
        null,
        false,
        '2023-03-02 12:00:00',
        '2023-03-02 12:00:00',
    ),
    new Task(
        3,
        'Learn programming',
        'Task 3 desctription',
        'Task 3 long desctription',
        true,
        '2023-03-03 12:00:00',
        '2023-03-03 12:00:00',
    ),
    new Task(
        4,
        'Take dogs for a walk',
        'Task 4 desctription',
        null,
        false,
        '2023-03-04 12:00:00',
        '2023-03-04 12:00:00',
    ),
];
*/

/* Do 35 odcinka 'edit'
Route::get('/tasks/{id}/edit', function($id) /*Do 29: use ($tasks)/ {
        return view('edit', [
            'task'=> Task::findOrFail($id),
            ]);
})->name('tasks.edit');*/
//
/* Do 35 odcinka Route 'show'
Route::get('/tasks/{id}', function($id) /*Do 29: use ($tasks)/ {
    /* Do 29 odcinka:
    $task = collect($tasks)->firstWhere('id', $id);
    // Kod ten przeszukuje kolekcję $tasks w poszukiwaniu pierwszego elementu, 
    // który ma atrybut 'id' równy wartości zmiennej $id. 
    // Wynik jest przypisywany do zmiennej $task.

    if(!$task){
        abort(Response::HTTP_NOT_FOUND);
    }
    return view('show', ['task' => $task]);
    *

    return view('show', [
        'task'=> Task::findOrFail($id),
        ]);
})->name('tasks.show');
*/
//
/* Do 35 odcinka Route 'update'
Route::put('/tasks/{id}', function($id, Request $request) {
    $data = $request->validate([
        'title' =>'required|max:255',
        'description'=> 'required',
        'long_description'=> 'required',
    ]);

    $task = Task::findOrFail($id);
    $task->title = $data['title'];
    $task->description = $data['description'];
    $task->long_description = $data['long_description'];

    $task->save();

    return redirect()->route('tasks.show', ['id' => $task->id])
        ->with('success','Task updated successfully');
        //Przekierowanie wraz z zmienną sasyjną o nazwie 'success' i wartości 'Task ...'
})->name('tasks.update');
*/

// Odbiera dane z formularza do edytowania rekordu w bazie danych
/* Do 35 odcinka Route 'store'
Route::post('/tasks', function(Request $request) {
    $data = $request->validate([
        'title' =>'required|max:255',
        'description'=> 'required',
        'long_description'=> 'required',
    ]);

    $task = new Task;
    $task->title = $data['title'];
    $task->description = $data['description'];
    $task->long_description = $data['long_description'];

    $task->save();

    return redirect()->route('tasks.show', ['id' => $task->id])
        ->with('success','Task created successfully');
        //Przekierowanie wraz z zmienną sasyjną o nazwie 'success' i wartości 'Task ...'
})->name('tasks.store');
*/
//