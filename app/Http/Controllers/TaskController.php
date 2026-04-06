<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Возвращает список всех задач
     */
    public function index()
    {
        // Возвращает все задачи в формате JSON.
        $tasks = Task::all();

        return response()->json($tasks);
    }

    /**
     * Создает новую задачу
     */
    public function store(Request $request)
    {
        // Проверяет входящие данные перед созданием задачи.
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|max:50',
        ]);

        // Создает задачу и возвращает ее с кодом 201.
        $task = Task::create($validated);

        return response()->json([
            'message' => 'Задача успешно создана',
            'task' => $task,
        ], 201);
    }

    /**
     * Возвращает одну задачу
     */
    public function show(Task $task)
    {
        // Возвращает найденную задачу в формате JSON.
        return response()->json($task);
    }

    /**
     * Обновляет существующую задачу
     */
    public function update(Request $request, Task $task)
    {
        // Проверяет входящие данные перед обновлением задачи.
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|max:50',
        ]);

        // Обновляет задачу и возвращает актуальные данные.
        $task->update($validated);

        return response()->json([
            'message' => 'Задача успешно обновлена',
            'task' => $task,
        ]);
    }

    /**
     * Удаляет задачу
     */
    public function destroy(Task $task)
    {
        // Удаляет задачу и сообщает об успешном удалении.
        $task->delete();

        return response()->json([
            'message' => 'Задача успешно удалена',
        ]);
    }
}
