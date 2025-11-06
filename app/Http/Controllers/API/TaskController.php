<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TaskService;

class TaskController extends Controller
{
    protected $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return $this->service->getAll(auth()->id());
    }

    public function show($id)
    {
        return $this->service->getById(auth()->id(), $id);
    }

    public function store(Request $request)
    {
        return $this->service->create(auth()->id(), $request->all());
    }

    public function update(Request $request, $id)
    {
        return $this->service->update(auth()->id(), $id, $request->all());
    }

    public function destroy($id)
    {
        return $this->service->delete(auth()->id(), $id);
    }
}
