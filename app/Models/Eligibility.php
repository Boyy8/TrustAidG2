<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eligibility extends Model
{
    protected $table = 'eligibilities';
    protected $primaryKey = 'eligibilityId';

    protected $fillable = [
        'userId',
        'financialId',
        'criteriaId',
        'semester',
        'screeningResult',
        'screeningRemarks',
        'eligibilityStatus',
        'verifiedBy',
        'verificationDate',
        'justification',
        'notificationStatus',
        'notificationDate',
    ];

    protected function casts(): array
    {
        return [
            'verificationDate' => 'date',
            'notificationDate' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function financial()
    {
        return $this->belongsTo(Financial::class, 'financialId', 'financialId');
    }

    public function criteria()
    {
        return $this->belongsTo(SelectionCriteria::class, 'criteriaId', 'criteriaId');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verifiedBy', 'userId');
    }

    /**
     * Evaluate one student against a SelectionCriteria record.
     *
     * @return array{screeningResult: string, screeningRemarks: string, financialId: ?int}
     */
    public static function evaluateStudent(User $student, SelectionCriteria $criteria): array
    {
        $failures = [];
        $financial = $student->financial;

        if ($criteria->maxFamilyIncome !== null) {
            if (! $financial || $financial->familyIncome === null) {
                $failures[] = 'Missing family income data.';
            } elseif ((float) $financial->familyIncome > (float) $criteria->maxFamilyIncome) {
                $failures[] = 'Family income exceeds maximum limit.';
            }
        }

        if ($criteria->minCgpa !== null) {
            if ($student->cgpa === null) {
                $failures[] = 'Missing CGPA data.';
            } elseif ((float) $student->cgpa < (float) $criteria->minCgpa) {
                $failures[] = 'CGPA is below minimum requirement.';
            }
        }

        $booleanRules = [
            ['field' => 'zakatStatus', 'rule' => $criteria->zakatRule, 'label' => 'Zakat'],
            ['field' => 'scholarshipStatus', 'rule' => $criteria->scholarshipRule, 'label' => 'Scholarship'],
            ['field' => 'ptptnStatus', 'rule' => $criteria->ptptnRule, 'label' => 'PTPTN'],
        ];

        foreach ($booleanRules as $item) {
            if ($item['rule'] === 'any') {
                continue;
            }
            $hasStatus = (bool) ($financial?->{$item['field']} ?? false);
            if ($item['rule'] === 'required' && ! $hasStatus) {
                $failures[] = "{$item['label']} is required.";
            } elseif ($item['rule'] === 'excluded' && $hasStatus) {
                $failures[] = "{$item['label']} is excluded.";
            }
        }

        $isEligible = count($failures) === 0;

        return [
            'screeningResult' => $isEligible ? 'eligible' : 'ineligible',
            'screeningRemarks' => $isEligible ? 'Meets all active selection criteria.' : implode(' ', $failures),
            'financialId' => $financial?->financialId,
        ];
    }

    /**
     * Screen all students against the active SelectionCriteria.
     * Updates pending records only; never overwrites approved or rejected records.
     *
     * @return array{ok: bool, message: string, screened: int, skipped: int, semester: ?string}
     */
    public static function runScreeningForActiveCriteria(): array
    {
        $criteria = SelectionCriteria::where('isActive', true)
            ->orderByDesc('criteriaId')
            ->first();

        if (! $criteria) {
            return [
                'ok' => false,
                'message' => 'No active selection criteria found. Please ask TD HEPA to set active criteria first.',
                'screened' => 0,
                'skipped' => 0,
                'semester' => null,
            ];
        }

        $students = User::whereHas('role', fn ($q) => $q->where('roleName', 'Student'))
            ->with('financial')
            ->get();

        $screened = 0;
        $skipped = 0;

        foreach ($students as $student) {
            $existing = self::where('userId', $student->userId)
                ->where('semester', $criteria->semester)
                ->first();

            if ($existing && in_array(strtolower((string) $existing->eligibilityStatus), ['approved', 'rejected'], true)) {
                $skipped++;
                continue;
            }

            $evaluation = self::evaluateStudent($student, $criteria);

            if ($existing) {
                $existing->update([
                    'financialId' => $evaluation['financialId'],
                    'criteriaId' => $criteria->criteriaId,
                    'screeningResult' => $evaluation['screeningResult'],
                    'screeningRemarks' => $evaluation['screeningRemarks'],
                ]);
            } else {
                self::create([
                    'userId' => $student->userId,
                    'financialId' => $evaluation['financialId'],
                    'criteriaId' => $criteria->criteriaId,
                    'semester' => $criteria->semester,
                    'screeningResult' => $evaluation['screeningResult'],
                    'screeningRemarks' => $evaluation['screeningRemarks'],
                    'eligibilityStatus' => 'pending',
                    'notificationStatus' => 'not_sent',
                ]);
            }

            $screened++;
        }

        return [
            'ok' => true,
            'message' => "Screening completed for {$criteria->semester}: {$screened} student(s) screened, {$skipped} finalized record(s) preserved.",
            'screened' => $screened,
            'skipped' => $skipped,
            'semester' => $criteria->semester,
        ];
    }
}