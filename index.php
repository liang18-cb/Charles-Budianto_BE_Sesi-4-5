use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTasksTable extends Migration
{
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('priority');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tasks');
    }
}

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority'
    ];
}

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|string|in:Low,Medium,High,Urgent',
        ];
    }
}

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|string|in:Low,Medium,High,Urgent',
        ];
    }
}

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // READ ALL: GET /api/tasks
    public function index()
    {
        $tasks = Task::all();
        return response()->json(['message' => 'Tasks retrieved successfully.', 'data' => $tasks], 200);
    }
    
    // READ ONE: GET /api/tasks/{id}
    public function show($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found.'], 404);
        }

        return response()->json(['message' => 'Task retrieved successfully.', 'data' => $task], 200);
    }

    // CREATE: POST /api/tasks
    public function store(StoreTaskRequest $request) 
    {
        $task = Task::create($request->validated());

        return response()->json(['message' => 'Task created successfully.', 'data' => $task], 201);
    }

    // UPDATE: PUT/PATCH /api/tasks/{id}
    public function update(UpdateTaskRequest $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found.'], 404);
        }
        
        $task->update($request->validated());

        return response()->json(['message' => 'Task updated successfully.', 'data' => $task], 200);
    }

    // DELETE: DELETE /api/tasks/{id}
    public function destroy($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found.'], 404);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully.'], 200);
    }
}

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Resource ini mendaftarkan 5 endpoint CRUD: index, show, store, update, destroy
Route::resource('tasks', TaskController::class)->except([
    'create', 
    'edit'
]);
