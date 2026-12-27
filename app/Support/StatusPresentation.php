<?php

namespace App\Support;

use BackedEnum;

class StatusPresentation
{
    private const PRESENTATION = [
        'new' => ['New', 'bg-[#EDE5FF] text-[#5018B5]'],
        'awaiting_tutor' => ['Awaiting mentor', 'bg-[#EDE5FF] text-[#5018B5]'],
        'accepted' => ['Accepted', 'bg-[#EDE5FF] text-[#5018B5]'],
        'invited' => ['Invitation', 'bg-[#EDE5FF] text-[#5018B5]'],
        'awaiting_payment' => ['Payment due', 'bg-[#EDE5FF] text-[#5018B5]'],
        'scheduled' => ['Scheduled', 'bg-[#EDE5FF] text-[#5018B5]'],
        'completed' => ['Completed', 'bg-[#EDE5FF] text-[#5018B5]'],
        'declined' => ['Declined', 'bg-[#F6F2FF] text-[#5F5B7A]'],
        'expired' => ['Expired', 'bg-[#F6F2FF] text-[#5F5B7A]'],
        'cancelled' => ['Cancelled', 'bg-[#F6F2FF] text-[#5F5B7A]'],
        'active' => ['Active', 'bg-[#EDE5FF] text-[#5018B5]'],
        'approved' => ['Approved', 'bg-[#EDE5FF] text-[#5018B5]'],
        'pending' => ['Pending', 'bg-[#F6F2FF] text-[#5018B5]'],
        'draft' => ['Draft', 'bg-[#F6F2FF] text-[#5F5B7A]'],
        'rejected' => ['Rejected', 'bg-[#F6F2FF] text-[#5F5B7A]'],
        'suspended' => ['Suspended', 'bg-[#F6F2FF] text-[#5F5B7A]'],
        'changes_requested' => ['Changes requested', 'bg-[#EDE5FF] text-[#5018B5]'],
    ];

    /** @return array{label: string, classes: string} */
    public static function for(string|BackedEnum $status): array
    {
        $key = $status instanceof BackedEnum ? $status->value : $status;
        [$label, $classes] = self::PRESENTATION[$key] ?? [str($key)->replace('_', ' ')->title()->toString(), 'bg-[#F6F2FF] text-[#5F5B7A]'];

        return compact('label', 'classes');
    }
}
