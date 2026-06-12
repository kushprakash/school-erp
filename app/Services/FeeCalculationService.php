<?php

namespace App\Services;

use App\Models\Student;
use App\Models\FeeAssignment;
use App\Models\FeeCollectionDetail;
use App\Models\AcademicSession;
use Illuminate\Support\Facades\DB;

class FeeCalculationService
{
    /**
     * Calculate monthly fee dues for a student in a given session.
     * 
     * @param int $studentId
     * @param int $sessionId
     * @return array
     */
    public function calculateStudentDue($studentId, $sessionId)
    {
        $student = Student::with(['currentAcademic', 'feeAssignments.feeStructure.feeTypes'])->find($studentId);
        
        if (!$student || !$student->currentAcademic) {
            return [];
        }

        // Usually an academic session spans 12 months (April to March)
        // We iterate through these months
        $months = [
            4 => 'April', 5 => 'May', 6 => 'June', 7 => 'July', 
            8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 
            12 => 'December', 1 => 'January', 2 => 'February', 3 => 'March'
        ];

        // Fetch past collections
        // For simplicity, assuming fee_collection_details has month, year and amount
        $collections = FeeCollectionDetail::whereHas('feeCollection', function($q) use ($studentId) {
            $q->where('student_id', $studentId);
        })->get();

        $demandSlip = [];
        $totalOutstandingDue = 0;

        foreach ($months as $monthNum => $monthName) {
            // Check student active status in this month. 
            // In a full implementation, we'd check student_status_histories against the month/year.
            // For now, if the student is 'active', they are billed.
            // If they are 'dropped', we only show past unpaid dues but do not generate new fees.
            
            $monthFeeTypes = [];
            $monthTotalAmount = 0;
            $monthPaidAmount = 0;

            // Find applicable assignments
            foreach ($student->feeAssignments as $assignment) {
                // If the month is within the start_month and end_month of the assignment
                // We assume start_month and end_month map to the 1-12 range starting from April
                // Since 1-12 can be tricky to compare when April is 4 and March is 3, 
                // we map them to a 1-12 logical sequence where April=1, March=12
                
                $logicalStart = $this->getLogicalMonth($assignment->start_month);
                $logicalEnd = $this->getLogicalMonth($assignment->end_month);
                $logicalCurrent = $this->getLogicalMonth($monthNum);

                if ($logicalCurrent >= $logicalStart && $logicalCurrent <= $logicalEnd) {
                    // Structure applies this month
                    foreach ($assignment->feeStructure->feeTypes as $type) {
                        $feeTypeId = $type->id;
                        $amount = $type->pivot->amount;
                        
                        // Check if paid
                        $paid = $collections->where('fee_type_id', $feeTypeId)
                                            ->where('month', $monthNum)
                                            ->sum('amount');
                                            
                        $due = $amount - $paid;

                        if (!isset($monthFeeTypes[$feeTypeId])) {
                            $monthFeeTypes[$feeTypeId] = [
                                'type_name' => $type->name,
                                'amount' => 0,
                                'paid' => 0,
                                'due' => 0
                            ];
                        }

                        $monthFeeTypes[$feeTypeId]['amount'] += $amount;
                        $monthFeeTypes[$feeTypeId]['paid'] += $paid;
                        $monthFeeTypes[$feeTypeId]['due'] += $due;

                        $monthTotalAmount += $amount;
                        $monthPaidAmount += $paid;
                    }
                }
            }

            // Only add month if there are fees
            if ($monthTotalAmount > 0 || $monthPaidAmount > 0) {
                $monthDue = $monthTotalAmount - $monthPaidAmount;
                $totalOutstandingDue += $monthDue;

                $demandSlip[] = [
                    'month_num' => $monthNum,
                    'month_name' => $monthName,
                    'total_amount' => $monthTotalAmount,
                    'paid_amount' => $monthPaidAmount,
                    'due_amount' => $monthDue,
                    'fee_details' => array_values($monthFeeTypes)
                ];
            }
        }

        return [
            'student' => $student,
            'demand_slip' => $demandSlip,
            'total_outstanding' => $totalOutstandingDue
        ];
    }

    private function getLogicalMonth($monthNum)
    {
        // Maps April(4) -> 1, March(3) -> 12
        $map = [
            4=>1, 5=>2, 6=>3, 7=>4, 8=>5, 9=>6, 10=>7, 11=>8, 12=>9, 1=>10, 2=>11, 3=>12
        ];
        return $map[$monthNum] ?? 0;
    }
}
