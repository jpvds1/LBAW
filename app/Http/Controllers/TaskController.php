<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Models\Comment;
use App\Models\Assigned;
use App\Models\Logbook;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Notification;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ValidationController;


class TaskController extends Controller
{
    private $notificationController;

    public function __construct()
    {
        $this->notificationController = new NotificationController();
    }
    public function showTask(string $idproject, string $idtask): View
    {
        if(ValidationController::validateUrl(null, $idproject, $idtask)){
            return view('pages.invalidurl');
        }

        $project = Project::findOrFail($idproject);
        $task = Task::findOrFail($idtask);
        $author = User::findOrFail($task->idauthor);

        $this->authorize('showTask', $task);

        return view('pages.taskdetails', ['task' => $task, 'project' => $project, 'author' => $author]);

    }



    public function showTaskForm(): View
    {
        $this->authorize('showTaskForm', Task::class);
        return view('pages.createtask');
    }

    public function createComment(Request $request)
    {
        $userid = Auth::user()->getId();
        $task = Task::findOrFail($request->idtask);

        $request->validate([
            'comment' => 'required|string|max:400',
        ]);

        $this->authorize('createComment', $task);

        Comment::create([
            'iduser' => $userid,
            'idtask' => $request->idtask,
            'content' => $request->comment,
            'date' => date('Y-m-d')
        ]);

        return redirect('project/' . strval($request->idproject) . '/task/' . strval($request->idtask))->withSuccess('You have successfully created a comment!')->withError('Comment failed!');
    }



    public function createTask(Request $request)
    {
        $userid = Auth::user()->getId();

        $request->validate([
            'name' => 'required|string|max:30',
            'description' => 'required|string|max:400',
            'status' => 'required',
            'priority' => 'required'
        ]);

        //$this->authorize('createTask', $request->idproject, Task::class);

        Task::create([
            'idproject' => $request->id,
            'idauthor' => $userid,
            'name' => $request->name,
            'description' => $request->description,
            'date' => date('Y-m-d'),
            'priority' => $request->priority,
            'status' => $request->status
        ]);

        $logbook = new Logbook();
        $logbook->idproject = $request->id;
        $logbook->idauthor = $userid;
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->action = 'create task';
        $logbook->description = User::findOrFail($userid)->getName() . ' created task ' . $request->name;
        $logbook->save();

        return redirect('project/' . strval($request->id) . '/tasks')->withSuccess('You have successfully created a task!');
    }

    public function showTaskEditForm(string $idproject, string $idtask): View
    {
        if(ValidationController::validateUrl(null, $idproject, $idtask)){
            return view('pages.invalidurl');
        }
        $project = Project::findOrFail($idproject);
        $task = Task::findOrFail($idtask);
        $author = User::findOrFail($task->idauthor);

        $this->authorize('showTaskEditForm', $task);

        return view('pages.edittask', ['task' => $task, 'project' => $project, 'author' => $author]);
    }

    public function completeTask(Request $request)
    {
        $task = Task::findOrFail($request->idtask);

        $this->authorize('completeTask', $task);

        $task->update([
            'status' => 'finished'
        ]);

        $logbook = new Logbook();
        $logbook->idproject = $task->getIdProject();
        $logbook->idauthor = Auth::user()->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->action = 'complete task';
        $logbook->description = Auth::user()->getName() . ' completed task ' . $task->name;
        $logbook->save();

        $this->notificationController->sendTaskNotification('task completed', $task->getIdProject(), $task->getId());

        return redirect('project/' . strval($task->getIdProject()) . '/checklist')->withSuccess('Task completed successfully!');
    }

    public function uncompleteTask(Request $request)
    {
        $task = Task::findOrFail($request->idtask);

        $this->authorize('uncompleteTask', $task);

        $task->update([
            'status' => 'in progress'
        ]);

        $logbook = new Logbook();
        $logbook->idproject = $task->getIdProject();
        $logbook->idauthor = Auth::user()->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->action = 'revert task status';
        $logbook->description = Auth::user()->getName() . ' reverted status of task ' . $task->name;
        $logbook->save();

        $this->notificationController->sendTaskNotification('task uncompleted', $task->getIdProject(), $task->getId());

        return redirect('project/' . strval($task->getIdProject()) . '/checklist')->withSuccess('Task completed successfully!');
    }

    public function editTask(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:30',
            'description' => 'required|string|max:400',
            'priority' => 'required',
            'status' => 'required'
        ]);
        $task = Task::findOrFail($request->idtask);
        $this->authorize('editTask', $task);

        if($task->status != 'finished' && $request->status == 'finished')
        {
            $this->notificationController->sendTaskNotification('task completed', $task->getIdProject(), $task->getId());
        }
        else if($task->status == 'finished' && $request->status != 'finished')
        {
            $this->notificationController->sendTaskNotification('task uncompleted', $task->getIdProject(), $task->getId());
        }

        $task->update([
            'idauthor' => $task->idauthor,
            'name' => $request->name,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => $request->status
        ]);

        $logbook = new Logbook();
        $logbook->idproject = $request->idproject;
        $logbook->idauthor = Auth::user()->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->action = 'edit task';
        $logbook->description = Auth::user()->getName() . ' edited task ' . $request->name;
        $logbook->save();

        return redirect('project/' . strval($request->idproject) . '/task/' . strval($request->idtask))->withSuccess('You have successfully edited a task!');
    }

    public function assignMember(Request $request)
    {
        $task = Task::findOrFail($request->idtask);

        $this->authorize('assignMember', $task);

        $task->assignments()->create([
            'iduser' => $request->iduser,
            'idtask' => $request->idtask
        ]);

        $logbook = new Logbook();
        $logbook->idproject = $request->idproject;
        $logbook->idauthor = Auth::user()->getId();
        $logbook->date = date('Y-m-d H:i:s');
        $logbook->action = 'assign task';
        $logbook->description = Auth::user()->getName() . ' assigned member ' . User::findOrFail($request->iduser)->getName() . ' to task ' . $task->name;
        $logbook->save();

        $this->notificationController->sendUserProjectNotification($request->iduser, 'task assigned', $request->idproject, $request->idtask);

        return redirect('project/' . strval($request->idproject) . '/task/' . strval($request->idtask))->withSuccess('Member assigned successfully!');
    }

    public function unassignMember(string $idproject, string $idtask, string $iduser)
    {
        if(ValidationController::validateUrl($iduser, $idproject, $idtask)){
            return view('pages.invalidurl');
        }
        $task = Task::findOrFail($idtask);

        $this->authorize('unassignMember', $task);
        $assignment = Assigned::where('iduser', $iduser)
            ->where('idtask', $idtask)
            ->first();

        if ($assignment) {
            $assignment->delete();

            $logbook = new Logbook();
            $logbook->idproject = $idproject;
            $logbook->idauthor = Auth::user()->getId();
            $logbook->date = date('Y-m-d H:i:s');
            $logbook->action = 'unassign task';
            $logbook->description = Auth::user()->getName() . ' unassigned member ' . User::findOrFail($iduser)->getName() . ' from task ' . $task->name;
            $logbook->save();

            $this->notificationController->sendUserProjectNotification($iduser, 'task unassigned', $idproject, $idtask);

            return redirect('project/' . strval($idproject) . '/task/' . strval($idtask))->withSuccess('Member unassigned successfully!');
        } else {
            return redirect('project/' . strval($idproject) . '/task/' . strval($idtask))->withErrors('Member assignment not found!');
        }
    }

    private function searchTaskFTS(string $input, string $idproject)
    {
        $input = empty($input) ? "*" : $input . ':*';
        $length = strlen($input);

        for ($i = 0; $i < $length; $i++) {
            if ($input[$i] == ' ') {
                $input[$i] = '&';
            }
        }

        $project = Project::findOrFail($idproject);
        $tasks = Task::select('tasks.idtask', 'tasks.name')
            ->whereRaw("tasks.tsvectors @@ to_tsquery(?)", [$input])
            ->where('tasks.idproject', $idproject)
            ->orderByRaw("ts_rank(tasks.tsvectors, to_tsquery(?)) ASC", [$input])
            ->get();

        return view('pages.tasks', ['project' => $project, 'tasks' => $tasks]);
    }

    private function searchTaskExact(string $input, string $idproject)
    {
        $project = Project::findOrFail($idproject);
        $tasks = Task::select('tasks.idtask', 'tasks.name')
            ->where('tasks.name', $input)
            ->where('tasks.idproject', $idproject)
            ->orderBy('tasks.idauthor')
            ->get();

        return view('pages.tasks', ['project' => $project, 'tasks' => $tasks]);
    }

    public function searchTask(string $idproject, Request $request)
    {
        $input = $request->get('searchtask');
        if ($input == NULL) {
            $project = Project::findOrFail($idproject);
            return view('pages.tasks', ['project' => $project, 'tasks' => $project->tasks]);
        }
        if ((strlen($input) > 2) and ($input[0] == '"') and ($input[strlen($input) - 1] == '"')) {
            return $this->searchTaskExact(substr($input, 1, strlen($input) - 2), $idproject);
        }
        return $this->searchTaskFTS($input, $idproject);
    }
}
