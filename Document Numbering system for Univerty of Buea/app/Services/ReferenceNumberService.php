<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Department;
use Carbon\Carbon;

class ReferenceNumberService
{
    /**
     * Generate the next reference number for a document in the given department.
     *
     * @param int $departmentId
     * @return string
     */
    public function generateNextReferenceNumber($departmentId)
    {
        $department = Department::with('faculty')->findOrFail($departmentId);
        $facultyCode = $department->faculty->code;
        $departmentCode = $department->code;
        $currentYear = Carbon::now()->year;
        $uB          = 'UB';

        // Get the latest document for the department
        $lastDocument = Document::where('department_id', $departmentId)
            ->orderBy('created_at', 'desc')
            ->first();

        // Generate the next sequence number
        if ($lastDocument) {
            $lastNumber = (int) substr($lastDocument->reference_number, -12);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        // Format the next number to be 3 digits with leading zeros
        $nextNumberFormatted = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Combine to form the reference number
        $referenceNumber = sprintf("%s-%s-%s-%s-%s",$currentYear ,$nextNumberFormatted,$uB ,$facultyCode ,$departmentCode, );

        return $referenceNumber;
    }
}
