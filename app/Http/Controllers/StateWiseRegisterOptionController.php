<?php
namespace App\Http\Controllers;

use App\Models\StateWiseRegisterOption;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StateWiseRegisterOptionController extends Controller
{
    public function index(Request $request)
    {
        $query = StateWiseRegisterOption::query()->where('is_active',1);
        if($request->filled('state_id')){
            $sid = (int)$request->get('state_id');
            if($sid !== 0){
                $query->where(function($q) use ($sid){
                    $q->where('state_id',$sid)->orWhere('state_id',0); // include globals
                });
            }
        }

        $grouped = DB::table('state_wise_register_option as r')
            ->leftJoin('states as s','s.id','=','r.state_id')
            ->selectRaw("COALESCE(s.state_name,'All States') as state_name, r.state_id, COUNT(r.id) as register_count")
            ->where('r.is_active',1)
            ->groupBy('r.state_id','s.state_name')
            ->orderBy('state_name')
            ->get();

        $data = [
            'grouped' => $grouped,
            'states' => State::orderBy('state_name')->get(),
            'page' => 'StateWiseRegisterOption.index',
            'modelPopFiles' => ['StateWiseRegisterOption.register_modal_pop_up'],
        ];
        return view('admin-main-view',$data);
    }

    public function listByState(Request $request)
    {
        $stateId = (int)$request->get('state_id',0);
    $rows = StateWiseRegisterOption::where('is_active',1)
            ->when($stateId !== -1, function($q) use ($stateId){
                if($stateId === 0){
                    // only global + explicit global state_id=0
                    $q->where('state_id',0);
                } else {
                    $q->where(function($qq) use ($stateId){
                        $qq->where('state_id',$stateId)->orWhere('state_id',0); // include global in a state scope
                    });
                }
            })
            ->orderBy('register_name')
            ->get();
        return response()->json($rows);
    }

    public function create(Request $request)
    {
        $id = $request->query('id');
    $row = $id ? StateWiseRegisterOption::findOrFail($id) : null;
        $data = [
            'edit' => (bool)$row,
            'row' => $row,
            'states' => State::orderBy('state_name')->get(),
            'page' => 'StateWiseRegisterOption.add_register',
        ];
        return view('admin-main-view',$data);
    }

    public function storeOrUpdate(Request $request)
    {
        $id = $request->id ?? null;
        $validated = $request->validate([
            'state_id' => 'required|integer|min:0', // 0 = all
            'register_name' => 'required|string|max:255',
            'register_prefix' => [ 'nullable','string','max:50', Rule::unique('state_wise_register_option','register_prefix')->ignore($id) ],
            'html_form_name' => 'nullable|string|max:255',
            'directory_name' => 'nullable|string|max:255',
            'view_file_name' => 'nullable|string|max:255',
            'function_url_name' => 'nullable|string|max:255',
            'bulkss3pdfsave_functions' => 'nullable|string|max:255',
            'occurrence' => ['nullable', Rule::in(['monthly','quarterly','half_yearly','yearly'])],
            'description' => 'nullable|string|max:500'
        ]);
        $validated['is_active'] = 1;
        if($id){
            $row = StateWiseRegisterOption::findOrFail($id);
            $row->update($validated);
            $msg = 'Register updated successfully';
        } else {
            $row = StateWiseRegisterOption::create($validated);
            $msg = 'Register created successfully';
        }
        return redirect()->route('statewise-register-option.index')->with('success',$msg);
    }

    public function destroy($id)
    {
        $row = StateWiseRegisterOption::findOrFail($id);
        $row->update(['is_active'=>0]);
        return response()->json(['status'=>true,'message'=>'Register deactivated']);
    }
}
