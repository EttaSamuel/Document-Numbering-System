<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use App\Services\ReferenceNumberService;
use League\CommonMark\Reference\Reference;

class DocumentController extends Controller
{
   protected $referenceNumberService;

   public function __construct(ReferenceNumberService $referenceNumberService)
   {
       $this->referenceNumberService = $referenceNumberService;
   }

    public function index(){
        $documents = Document::all();
        return view('documents.index', compact('documents'));
    }

    public function create(){
        $departments = Department::all();
        return view('documents.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' =>'required|string|max:255',
        'department_id' => 'required|exists:departments,id',
        'content' => 'nullable|string',
        ]);

        $referenceNumber = $this->referenceNumberService->generateNextReferenceNumber($request->department_id);
            Document::create([
                'title'=>$request->title,
                'reference_number' => $referenceNumber,
                'department_id'=>$request->department_id,
                'content' => $request->content,

            ]);
                

        return redirect('/documents')->with('success', 'Document created successfully');
    }
}
