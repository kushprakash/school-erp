<?php

namespace App\Services;

use App\Models\AcademicSession;
use App\Models\FeeCollection;
use App\Models\FeeCollectionDetail;
use App\Models\FeeStructure;
use App\Models\Student;
use App\Models\StudentTransport;
use Carbon\Carbon;

class FeeCalculationService
{
    public function buildStudentLedger(int $studentId, ?int $sessionId = null): array
    {
        $student = Student::with([
            'currentAcademic.schoolClass',
            'currentAcademic.section',
            'family',
            'feeAssignments.feeStructure.feeTypes',
        ])->find($studentId);

        if (!$student) {
            return [];
        }

        $session = $sessionId ? AcademicSession::find($sessionId) : AcademicSession::where('is_current', 1)->first();
        $sessionStart = $session?->start_date ? Carbon::parse($session->start_date)->startOfMonth() : Carbon::create(date('Y'), 4, 1);
        $sessionEnd = $session?->end_date ? Carbon::parse($session->end_date)->startOfMonth() : $sessionStart->copy()->addMonths(11);

        $admissionMonth = $student->admission_date
            ? Carbon::parse($student->admission_date)->startOfMonth()
            : $sessionStart->copy();

        $loopStart = $admissionMonth->greaterThan($sessionStart) ? $admissionMonth : $sessionStart->copy();
        if ($loopStart->greaterThan($sessionEnd)) {
            $loopStart = $sessionStart->copy();
        }

        $currentMonthEnd = Carbon::now()->startOfMonth();

        // Existing fee_collection_details for this student in this session
        $details = FeeCollectionDetail::whereHas('collection', function ($q) use ($studentId, $session) {
            $q->where('student_id', $studentId);
            if ($session) {
                $q->where('session_id', $session->id);
            }
        })->get();

        // Fallback class fee structures if student has no explicit feeAssignments
        $classStructures = collect();
        if ($student->feeAssignments->isEmpty() && $student->currentAcademic?->class_id) {
            $classStructures = FeeStructure::where('branch_id', $student->branch_id)
                ->where('class_id', $student->currentAcademic->class_id)
                ->with('feeTypes')
                ->get();
        }

        $transport = StudentTransport::where('student_id', $studentId)
            ->where('status', 'active')
            ->first();

        $transportFeeTypeId = null;
        if ($transport && (float) $transport->monthly_fee > 0) {
            $transportFeeType = \App\Models\FeeType::firstOrCreate(
                ['branch_id' => $student->branch_id, 'name' => 'Transport Fee'],
                ['code' => 'TRN', 'description' => 'Monthly Transport Fee', 'status' => 'active']
            );
            $transportFeeTypeId = (int) $transportFeeType->id;
        }

        $months = [];
        $totalDueUpToCurrent = 0;
        $totalSessionFee = 0;
        $totalSessionPaid = 0;

        $cursor = $loopStart->copy();
        $guard = 0;
        while ($cursor->lessThanOrEqualTo($sessionEnd) && $guard < 24) {
            $guard++;
            $mNum = (int) $cursor->month;
            $yr = (int) $cursor->year;
            $key = $cursor->format('Y-m');
            $label = $cursor->format('F Y');
            $isDueNow = $cursor->lessThanOrEqualTo($currentMonthEnd);

            $feeItemsMap = [];

            if ($student->feeAssignments->isNotEmpty()) {
                foreach ($student->feeAssignments as $assignment) {
                    if (!$assignment->feeStructure) {
                        continue;
                    }
                    $inRange = true;
                    if ($assignment->start_month && $assignment->end_month) {
                        $inRange = $this->getLogicalMonth($mNum) >= $this->getLogicalMonth($assignment->start_month)
                            && $this->getLogicalMonth($mNum) <= $this->getLogicalMonth($assignment->end_month);
                    }
                    if (!$inRange) {
                        continue;
                    }
                    $appMonths = $assignment->feeStructure->applicable_months;
                    if (is_array($appMonths) && count($appMonths) > 0 && !in_array($mNum, array_map('intval', $appMonths), true)) {
                        continue;
                    }
                    foreach ($assignment->feeStructure->feeTypes as $type) {
                        $fid = (int) $type->id;
                        $amt = (float) ($type->pivot->amount ?? 0);
                        if (!isset($feeItemsMap[$fid])) {
                            $feeItemsMap[$fid] = [
                                'fee_type_id' => $fid,
                                'type_name' => $type->name,
                                'amount' => 0.0,
                            ];
                        }
                        $feeItemsMap[$fid]['amount'] += $amt;
                    }
                }
            } else {
                foreach ($classStructures as $fs) {
                    $appMonths = $fs->applicable_months;
                    if (is_array($appMonths) && count($appMonths) > 0 && !in_array($mNum, array_map('intval', $appMonths), true)) {
                        continue;
                    }
                    foreach ($fs->feeTypes as $type) {
                        $fid = (int) $type->id;
                        $amt = (float) ($type->pivot->amount ?? 0);
                        if (!isset($feeItemsMap[$fid])) {
                            $feeItemsMap[$fid] = [
                                'fee_type_id' => $fid,
                                'type_name' => $type->name,
                                'amount' => 0.0,
                            ];
                        }
                        $feeItemsMap[$fid]['amount'] += $amt;
                    }
                }
            }

            if ($transport && (float) $transport->monthly_fee > 0 && $transportFeeTypeId) {
                if (!isset($feeItemsMap[$transportFeeTypeId])) {
                    $feeItemsMap[$transportFeeTypeId] = [
                        'fee_type_id' => $transportFeeTypeId,
                        'type_name' => 'Transport Fee',
                        'amount' => 0.0,
                    ];
                }
                $feeItemsMap[$transportFeeTypeId]['amount'] += (float) $transport->monthly_fee;
            }

            $monthTotalFee = 0.0;
            $monthTotalPaid = 0.0;
            $monthFeeItems = [];

            foreach ($feeItemsMap as $fid => $item) {
                $paid = (float) $details->filter(function ($d) use ($fid, $mNum, $yr) {
                    $sameType = (int) $d->fee_type_id === (int) $fid;
                    $sameMonth = (int) $d->month === $mNum;
                    $sameYear = !$d->year || (int) $d->year === $yr;
                    return $sameType && $sameMonth && $sameYear;
                })->sum('amount');

                $amt = round((float) $item['amount'], 2);
                $paid = round($paid, 2);
                $due = round(max(0, $amt - $paid), 2);

                $monthTotalFee += $amt;
                $monthTotalPaid += $paid;

                $monthFeeItems[] = [
                    'fee_type_id' => $fid,
                    'type_name' => $item['type_name'],
                    'amount' => $amt,
                    'paid' => $paid,
                    'due' => $due,
                ];
            }

            $monthDue = round(max(0, $monthTotalFee - $monthTotalPaid), 2);
            $monthAdvance = round(max(0, $monthTotalPaid - $monthTotalFee), 2);

            if ($isDueNow) {
                $totalDueUpToCurrent += $monthDue;
            }
            $totalSessionFee += $monthTotalFee;
            $totalSessionPaid += $monthTotalPaid;

            $months[] = [
                'key' => $key,
                'month_num' => $mNum,
                'year' => $yr,
                'label' => $label,
                'is_due_now' => $isDueNow,
                'total_fee' => round($monthTotalFee, 2),
                'total_paid' => round($monthTotalPaid, 2),
                'total_due' => $monthDue,
                'advance_paid' => $monthAdvance,
                'fee_items' => $monthFeeItems,
            ];

            $cursor->addMonth();
        }

        // Also include legacy unallocated collections (collections with 0 detail rows)
        $unallocatedPaid = (float) FeeCollection::where('student_id', $studentId)
            ->when($session, fn ($q) => $q->where('session_id', $session->id))
            ->whereDoesntHave('details')
            ->sum('total_amount');

        return [
            'student' => $student,
            'session' => $session,
            'months' => $months,
            'total_due_up_to_current' => round(max(0, $totalDueUpToCurrent - $unallocatedPaid), 2),
            'total_session_fee' => round($totalSessionFee, 2),
            'total_session_paid' => round($totalSessionPaid + $unallocatedPaid, 2),
            'total_session_due' => round(max(0, $totalSessionFee - ($totalSessionPaid + $unallocatedPaid)), 2),
            'unallocated_paid' => round($unallocatedPaid, 2),
        ];
    }

    public function buildDemandSlipForMonth(int $studentId, ?int $sessionId, string $targetMonthKey): array
    {
        $ledger = $this->buildStudentLedger($studentId, $sessionId);
        if (empty($ledger)) {
            return [];
        }

        $preDues = 0.0;
        $selectedMonth = null;
        $advancePaid = 0.0;

        foreach ($ledger['months'] as $m) {
            if ($m['key'] < $targetMonthKey) {
                $preDues += $m['total_due'];
                $advancePaid += $m['advance_paid'];
            } elseif ($m['key'] === $targetMonthKey) {
                $selectedMonth = $m;
                $advancePaid += $m['advance_paid'];
            }
        }

        if (!$selectedMonth) {
            $selectedMonth = [
                'key' => $targetMonthKey,
                'label' => Carbon::parse($targetMonthKey . '-01')->format('F Y'),
                'total_fee' => 0,
                'total_paid' => 0,
                'total_due' => 0,
                'advance_paid' => 0,
                'fee_items' => [],
            ];
        }

        $preDues = round(max(0, $preDues - ($ledger['unallocated_paid'] ?? 0)), 2);
        $currentMonthDue = round((float) $selectedMonth['total_due'], 2);
        $netPayable = round(max(0, $preDues + $currentMonthDue - $advancePaid), 2);

        return [
            'student' => $ledger['student'],
            'session' => $ledger['session'],
            'target_month' => $selectedMonth,
            'pre_dues' => $preDues,
            'current_month_fee' => $selectedMonth['total_fee'],
            'current_month_paid' => $selectedMonth['total_paid'],
            'current_month_due' => $currentMonthDue,
            'advance_paid' => round($advancePaid, 2),
            'net_payable' => $netPayable,
        ];
    }

    /**
     * Backward-compatible wrapper.
     */
    public function calculateStudentDue($studentId, $sessionId)
    {
        $ledger = $this->buildStudentLedger((int) $studentId, $sessionId ? (int) $sessionId : null);
        return [
            'student' => $ledger['student'] ?? null,
            'total_due' => $ledger['total_due_up_to_current'] ?? 0,
            'demand_slip' => $ledger['months'] ?? [],
        ];
    }

    private function getLogicalMonth($monthNum)
    {
        $map = [
            4 => 1, 5 => 2, 6 => 3, 7 => 4, 8 => 5, 9 => 6, 10 => 7, 11 => 8, 12 => 9, 1 => 10, 2 => 11, 3 => 12,
        ];
        return $map[(int) $monthNum] ?? 0;
    }
}
