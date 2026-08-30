<?php

namespace App\Http\Controllers;
use App\Exports\StudentExport;
use App\Models\Student;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
// use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\Snappy\Facades\SnappyPdf;
// use Spatie\Browsershot\Browsershot;

// use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\Paginator;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

use App\Imports\StudentImport;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // $users= User::select('id','name','email')->get();

        if ($request->ajax()) {
            // dd($request->ajax());
            $data = User::select(['id', 'name', 'email']);
            // dd($data);
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    $btn = '
                                <div class="d-flex justify-content-center gap-2">

                                    <button
                                        class="edit btn btn-warning btn-sm"
                                        data-id="' . $row->id . '"
                                        data-name="' . $row->name . '"
                                        data-email="' . $row->email . '"
                                        data-password="' . $row->password . '">
                                        Edit
                                    </button>

                                    <button
                                        class="delete btn btn-danger btn-sm"
                                        data-id="' . $row->id . '">
                                        Delete
                                    </button>

                                </div>';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('users');
    }




    public function __construct()
    {
        Paginator::useBootstrap();
    }
    public function create_student()
    {
        return view('create_student_form');
    }

    public function show_records(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('class', 'LIKE', '%' . $request->search . '%');
            });
        }

        $student = $query->paginate(10);
        // Format date
    $student->getCollection()->transform(function ($item) {
        $item->created_at_formatted = $item->created_at->format('d-M-Y');
        return $item;
    });

        //  AJAX response
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Records Fetched Successfully',
                'data' => $student->items(),
                'pagination' => $student->links('pagination::bootstrap-5')->render()
            ]);
        }

        return view('records', ['data' => $student]);
    }
    // STORE USER
    public function storeUser(Request $request)
    {
        // dd($request);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email'
        ]);

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;

         User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password'=> $request->password
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'User Added Successfully'
        ]);

    }

    // UPDATE USER
    public function updateUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $request->id,
        ]);

        $user = User::find($request->id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'User Updated Successfully'
        ]);
    }

    // DELETE USER
    public function deleteUser(Request $request)
    {
        User::find($request->id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'User Deleted Successfully'
        ]);
    }

    // public function store(Request $request)
    // {
    //     // Manual validator (important for AJAX JSON response)
    //     $validator = Validator::make($request->all(), [
    //         'student_name' => 'required|string|max:255',
    //         'student_class' => 'required|string',
    //         'student_subject' => 'required|string',
    //         'student_marks' => 'required|numeric|min:0|max:100',
    //     ]);

    //     // If validation fails
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     // Duplicate check
    //     $exists = Student::where('name', $request->student_name)
    //         ->where('class', $request->student_class)
    //         ->where('subject', $request->student_subject)
    //         ->exists();

    //     if ($exists) {
    //         return response()->json([
    //             'errors' => [
    //                 'student_name' => ['This student already exists for selected class and subject.']
    //             ],
    //             'message' => 'Duplicate record found!'
    //         ], 422);
    //     }

    //     // Save data
    //     $student = new Student();
    //     $student->name = $request->student_name;
    //     $student->class = $request->student_class;
    //     $student->subject = $request->student_subject;
    //     $student->marks = $request->student_marks;
    //     $student->save();

    //     // Success response
    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Student record saved successfully!'
    //     ], 200);
    // }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_name' => 'required|string|max:255',
            'student_class' => 'required|string',
            'student_subject' => 'required|string',
            'student_marks' => 'required|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        //  CHECK IF UPDATE OR CREATE
        if ($request->id) {
            // UPDATE
            $student = Student::find($request->id);

            if (!$student) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ], 404);
            }

            // Duplicate check (ignore current record)
            $exists = Student::where('name', $request->student_name)
                ->where('class', $request->student_class)
                ->where('subject', $request->student_subject)
                ->where('id', '!=', $request->id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'errors' => [
                        'student_name' => ['Duplicate record exists!']
                    ]
                ], 422);
            }

            $student->name = $request->student_name;
            $student->class = $request->student_class;
            $student->subject = $request->student_subject;
            $student->marks = $request->student_marks;
            $student->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Student updated successfully!'
            ]);
        } else {
            // CREATE

            $exists = Student::where('name', $request->student_name)
                ->where('class', $request->student_class)
                ->where('subject', $request->student_subject)
                ->exists();

            if ($exists) {
                return response()->json([
                    'errors' => [
                        'student_name' => ['This student already exists']
                    ]
                ], 422);
            }

            $student = new Student();
            $student->name = $request->student_name;
            $student->class = $request->student_class;
            $student->subject = $request->student_subject;
            $student->marks = $request->student_marks;
            $student->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Student created successfully!'
            ]);
        }
    }

    public function delete(Request $request)
    {
        $student = Student::find($request->id);

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Record not found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Student deleted successfully!'
        ]);
    }

    public function import(Request $request)
    {
        
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file.required' => 'please select a file',
            'file.mimes' => 'Only Excel files (xlsx, xls, csv) are allowed.',
            'file.max' => 'File size must be less than 2MB.'
        ]);
        try {
            Excel::import(new StudentImport, $request->file('file'));

            return response()->json([
                'status' => 'success',
                'message' => 'Data imported successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Import failed: ' . $e->getMessage()
            ]);
        }

    }


    public function showMarksheet(Request $request)
    {
        $data = $request->all();
        $student_data_string = $data['record'];
        // dd($student_data);
        $student_data = json_decode($student_data_string, true);
        echo "<pre>";
        // print_r($student_data);
        echo "</pre>";
        $result = [];

        foreach ($student_data as $student) {

            $key = $student['name'];

            if (!isset($result[$key])) {
                $result[$key] = [
                    'name' => $student['name'],
                    'class' => $student['class'],
                    'subjects' => []
                ];
            }

            // Add "[]" here to APPEND the subject instead of OVERWRITING it
            $result[$key]['subjects'][] = [
                'subject' => $student['subject'],
                'marks' => $student['marks']
            ];
        }
        $finalArray = array_values($result);

        echo "<pre>";
        // print_r($finalArray);
        echo "</pre>";
        return view('marksheet', ['data' => $finalArray]);
    }

    public function export(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('class', 'LIKE', '%' . $request->search . '%');
            });
        }

        $students = $query->get();
        // dd($students);

        // Format data
        $newArray = $students->map(function ($item) {
            return [
                'name' => $item->name,
                'class' => $item->class,
                'subject' => $item->subject,
                'marks' => $item->marks
            ];
        });
        // dd($newArray);
        return Excel::download(new StudentExport($newArray), 'marksheet.xlsx');
    }

    public function downloadPage(Request $request)
    {
        // dd($request->all());
        $student_data_string = $request->input('record');
        $student_data = json_decode($student_data_string, true);

        $result = [];
        foreach ($student_data as $student) {
            $key = $student['name'];
            if (!isset($result[$key])) {
                $result[$key] = [
                    'name' => $student['name'],
                    'class' => $student['class'],
                    'subjects' => []
                ];
            }
            $result[$key]['subjects'][] = [
                'subject' => $student['subject'],
                'marks' => $student['marks']
            ];
        }
        // dd($result);
        $finalArray = array_values($result);

        $pdf = SnappyPdf::loadView('marksheet', ['data' => $finalArray]);

        // Set these options to handle Bootstrap 5 and local paths
        $pdf->setOption('enable-local-file-access', true);
        $pdf->setOption('viewport-size', '1280x1024');

        return $pdf->download('marksheet.pdf');
    }

}
