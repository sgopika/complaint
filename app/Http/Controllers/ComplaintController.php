<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Department;
use App\Models\ComplaintHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $complaints = Complaint::with('user', 'department')->get();
        return view('citizen.index', compact('complaints'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $department = Department::all();
        return view('citizen.create', compact('department'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'attachment' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'priority' => 'required|in:Low,Medium,High',


        ]);

        $complaint_no = rand(10000, 99999);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment')->store('complaints', 'public');
        }
        $res = Complaint::create(
            [
                'complaint_no' => $complaint_no,
                'user_id' => auth()->user()->id,
                'department_id' => $request->department_id,
                'subject' => $request->subject,
                'description' => $request->description,
                'attachment' => $file,
                'priority' => $request->priority,
                'status' => 'Pending',
                'submitted_date' => date('Y-m-d')
            ]
        );
        if ($res) {
            return redirect()->route('complaints.index')->with('status', 'Complaint filed....');
        } else {
            return redirect()->back()->with('status', 'Error....');
        }
    }

    /**
     * Display the specified resource.
     */
    public function admin_complaintlist()
    {
        $complaints = Complaint::with('user', 'department')->get();
        return view('admin.index', compact('complaints'));
    }

    public function assign_officer(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'status' => 'Assigned'
        ]);

        return redirect()->back()
            ->with('success', 'Complaint assigned successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function officer_complaintlist()
    {
        $auth_deptid = auth()->user()->department_id;

        $complaints = Complaint::with('department')->where('department_id', $auth_deptid)->where('status', 'Assigned')->get();
        return view('officer.index', compact('complaints'));
    }

    public function check_complaint(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $auth_deptid = auth()->user()->department_id;
        $department = Department::all();

        return view('officer.addremarks', compact('complaint', 'department'));
    }

    public function remarks_added(Request $request, Complaint $complaint)
    {
        // Check officer department
        $auth_deptid = auth()->user()->department_id;

        if ($complaint->department_id != $auth_deptid) {
            abort(403, 'Unauthorized Access');
        }

        // Validate
        $validated = $request->validate([
            'status' => 'required|in:In Progress,Resolved,Rejected',
            'remarks' => 'required|string'
        ]);

        DB::transaction(function () use ($complaint, $validated) {

            $old_status = $complaint->status;

            // Update complaint status
            $complaint->update([
                'status' => $validated['status']
            ]);

            // Save history
            ComplaintHistory::create([
                'updated_by' => auth()->id(),
                'complaint_id' => $complaint->id,
                'old_status' => $old_status,
                'new_status' => $validated['status'],
                'remarks' => $validated['remarks']
            ]);
        });

        return redirect()->route('officer_complaintlist')->with('success', 'Remarks added successfully');
    }

}
