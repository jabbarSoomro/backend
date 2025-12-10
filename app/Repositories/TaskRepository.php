<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    public function getAllForUser(int $userId, array $filters = []): Collection
    {
        $query = Task::where('user_id', $userId);

        if (isset($filters['project_id'])) {
            $query->filterByProject($filters['project_id']);
        }

        if (isset($filters['status'])) {
            $query->filterByStatus($filters['status']);
        }

        if (isset($filters['due_date'])) {
            $query->whereDate('due_date', $filters['due_date']);
        }

        // Handle tags filtering if needed (many-to-many is more complex, keeping simple for now or using whereHas)
        if (isset($filters['tag_ids']) && is_array($filters['tag_ids'])) {
             $query->whereHas('tags', function ($q) use ($filters) {
                 $q->whereIn('tags.id', $filters['tag_ids']);
             });
        }

        return $query->with(['project', 'tags'])->sortByDueDate('asc')->get();
    }

    public function findById(int $id): ?Task
    {
        return Task::with(['project', 'tags'])->find($id);
    }

    public function create(array $data): Task
    {
        $task = Task::create($data);

        if (isset($data['tags'])) {
            $task->tags()->sync($data['tags']);
        }

        return $task->load(['project', 'tags']);
    }

    public function update(int $id, array $data): Task
    {
        $task = Task::findOrFail($id);
        $task->update($data);

        if (isset($data['tags'])) {
            $task->tags()->sync($data['tags']);
        }

        return $task->load(['project', 'tags']);
    }

    public function delete(int $id): bool
    {
        return Task::destroy($id) > 0;
    }
}
