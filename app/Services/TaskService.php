<?php

namespace App\Services;

use App\Repositories\TaskRepositoryInterface;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Events\TaskCreated;

class TaskService
{
    protected $repo;

    public function __construct(TaskRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Liste des tâches de l'utilisateur
     */
    public function getAll($userId)
    {
        return response()->json($this->repo->allByUser($userId));
    }

    /**
     * Détails d'une tâche
     */
    public function getById($userId, $id)
    {
        $task = $this->repo->findByIdAndUser($id, $userId);

        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        return response()->json($task);
    }

    /**
     * Création d'une nouvelle tâche
     */
    public function create($userId, $data)
    {
        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data['user_id'] = $userId;
            $task = $this->repo->create($data);
            // 🔥 Diffuser l'événement ici
             // 🔥 Diffuse l’événement
            event(new TaskCreated($task));
            return response()->json([
                'success' => true,
                'message' => 'Task created successfully',
                'task' => $task
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error while creating task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mise à jour d'une tâche
     */
    public function update($userId, $id, $data)
    {
        $task = $this->repo->findByIdAndUser($id, $userId);

        if (!$task) {
            return response()->json(['error' => 'Task not found or forbidden'], 404);
        }

        $validator = Validator::make($data, [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $task = $this->repo->update($id, $data);
            return response()->json([
                'success' => true,
                'message' => 'Task updated successfully',
                'task' => $task
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => 'Update failed', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Suppression d'une tâche
     */
    public function delete($userId, $id)
    {
        $task = $this->repo->findByIdAndUser($id, $userId);

        if (!$task) {
            return response()->json(['error' => 'Task not found or forbidden'], 404);
        }

        try {
            $this->repo->delete($id);
            return response()->json(['message' => 'Task deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => 'Delete failed', 'details' => $e->getMessage()], 500);
        }
    }
}
