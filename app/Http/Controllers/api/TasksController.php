<?php

namespace App\Http\Controllers\api;

use App\Models\TasksModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Контроллер для управления API интерфейсом в модели @see TasksModel
 */
class TasksController
{
    /**
     * Отдаёт массив доступных задач
     * Если задач в БД нет отдаётся пустой массив []
     *
     * @return JsonResponse
     */
    public function getAll()
    {
        try {
            $response['data'] = TasksModel::all();
            $response['success'] = true;
        } catch (\Throwable $th) {
            $response['error'] = 'Execution error';
            $response['success'] = false;
        }

        return response()->json($response);
    }

    /**
     * Возвращает номер задачи по переданному ID задачи
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getById(Request $request)
    {
        try {
            $id = $this->validateId($request)['id'];

            $response['data'] = TasksModel::find($id);
            $response['success'] = true;
        } catch (ValidationException $th) {
            $response['error'] = $th->getMessage();
            $response['success'] = false;
        } catch (\Throwable $th) {
            $response['error'] = 'Execution error';
            $response['success'] = false;
        }

        return response()->json($response);
    }

    /**
     * Удаляет задачу по переданному ID задачи
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function deleteById(Request $request)
    {
        try {
            $id = $this->validateId($request)['id'];

            $response['data'] = [
                'id' => $id,
                'message' => 'Task has been deleted',
            ];
            $response['success'] = true;

            if (!TasksModel::destroy($id)) {
                unset($response['data']);
                $response['error'] = 'id not found';
                $response['success'] = false;
            }
        } catch (ValidationException $th) {
            $response['error'] = $th->getMessage();
            $response['success'] = false;
        } catch (\Throwable $th) {
            $response['error'] = 'Execution error';
            $response['success'] = false;
        }

        return response()->json($response);
    }

    /**
     * Создаёт новую задачу
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $this->validateData($request);

            $task = new TasksModel();

            $task->title = $validated['title'];
            $task->description = $validated['description'];
            $task->status = $validated['status'];

            $task->save();

            $response['data'] = [
                'id' => $task->id,
                'message' => 'Task has been created',
            ];

            $response['success'] = true;
        } catch (ValidationException $th) {
            $response['error'] = $th->getMessage();
            $response['success'] = false;
        } catch (\Throwable $th) {
            $response['error'] = 'Execution error';
            $response['success'] = false;
        }

        return response()->json($response);
    }

    /**
     * Обновляет задачу с переданным ID задачи
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function update(Request $request)
    {
        try {
            $id = $this->validateId($request)['id'];

            $validated = $this->validateData($request);

            $task = TasksModel::find($id);

            $task->title = $validated['title'];
            $task->description = $validated['description'];
            $task->status = $validated['status'];

            $task->save();

            $response['data'] = [
                'id' => $task->id,
                'message' => 'Task has been updated',
            ];

            $response['success'] = true;
        } catch (ValidationException $th) {
            $response['error'] = $th->getMessage();
            $response['success'] = false;
        } catch (\Throwable $th) {
            $response['error'] = $th->getMessage(); //'Execution error';
            $response['success'] = false;
        }

        return response()->json($response);
    }


    /**
     * Проверяет ID задачи
     *
     * @param Request $request
     * @return array
     */
    private function validateId(Request $request)
    {
        $request->merge(['id' => $request->route('id')]);

        return Validator::make(
            $request->all(),
            [
                'id' => ['required', 'integer', 'min:0', 'exists:tasks,id'],
            ],
            ['exists' =>  'The ID does not exist',]
        )->validate();

    }

    /**
     * Проверяет параметры задачи
     *
     * @param Request $request
     * @return array
     */
    private function validateData(Request $request)
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:1', 'max:191'],
            'description' => ['required', 'string', 'min:1', 'max:191'],
            'status' => ['required', 'string', 'min:1', 'max:191'],
        ]);
    }
}
