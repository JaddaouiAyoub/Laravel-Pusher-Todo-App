<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Events\TaskCreated;
use App\Models\Task;

Route::get('/test-broadcast', function () {
    $fakeTask = new Task(['title' => 'Tâche test', 'description' => 'Événement de test']);
    broadcast(new TaskCreated($fakeTask))->toOthers();
    return 'Événement envoyé !';
});
