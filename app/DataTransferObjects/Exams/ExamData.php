<?php

namespace App\DataTransferObjects\Exams;

use App\Http\Requests\Exams\SaveExamRequest;

class ExamData
{
    /**
     * @param list<string> $allowedGrades
     */
    public function __construct(
        public string $title,
        public int $durationMinutes,
        public int $requiredQuestions,
        public int $totalPoints,
        public int $passingPoints,
        public array $allowedGrades,
        public ?string $availableFrom,
        public bool $securityEnabled = true,
        public ?int $maxParticipants = null,
        public bool $shuffleQuestions = true,
        public bool $shuffleOptions = true,
    ) {}

    public static function fromRequest(SaveExamRequest $request): self
    {
        $maxParticipants = $request->input('max_participants');
        $maxParticipants = ($maxParticipants !== null && $maxParticipants !== '') ? (int) $maxParticipants : null;

        return new self(
            title: (string) $request->validated('title'),
            durationMinutes: (int) $request->validated('duration_minutes'),
            requiredQuestions: (int) $request->validated('required_questions'),
            totalPoints: (int) $request->validated('total_points'),
            passingPoints: (int) $request->validated('passing_points'),
            allowedGrades: normalize_school_grade_list((array) $request->input('allowed_grades', [])),
            availableFrom: $request->validated('available_from'),
            securityEnabled: (bool) $request->input('security_enabled', false),
            maxParticipants: $maxParticipants,
            shuffleQuestions: (bool) $request->input('shuffle_questions', true),
            shuffleOptions: (bool) $request->input('shuffle_options', true),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toAttributes(?int $createdBy = null, bool $forceInactive = false): array
    {
        $attributes = [
            'title' => $this->title,
            'duration_minutes' => $this->durationMinutes,
            'required_questions' => $this->requiredQuestions,
            'total_points' => $this->totalPoints,
            'passing_points' => $this->passingPoints,
            'allowed_grades' => $this->allowedGrades,
            'available_from' => $this->availableFrom,
            'security_enabled' => $this->securityEnabled,
            'max_participants' => $this->maxParticipants,
            'shuffle_questions' => $this->shuffleQuestions,
            'shuffle_options' => $this->shuffleOptions,
        ];

        if ($createdBy !== null) {
            $attributes['created_by'] = $createdBy;
        }

        if ($forceInactive) {
            $attributes['is_active'] = false;
        }

        return $attributes;
    }
}
