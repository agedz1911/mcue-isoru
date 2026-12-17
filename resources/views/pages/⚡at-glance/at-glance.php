<?php

use App\Models\DownloadSchedule;
use App\Models\ScheduleSession;
use Illuminate\Support\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Program at Glance')]
class extends Component
{
    private const DAYS = [
        '2027-04-03' => '3 April',
        '2027-05-06' => '6 May',
        '2027-05-07' => '7 May',
        '2027-05-08' => '8 May',
    ];

    private function scheduleDays(Collection $sessions): array
    {
        $roomName = fn ($session) => filled($session->room?->name) ? $session->room->name : 'Unassigned';

        $days = [];

        foreach (self::DAYS as $date => $label) {
            $daySessions = $sessions
                ->filter(fn ($session) => substr((string) $session->date, 0, 10) === $date)
                ->sortBy('sort')
                ->values();

            $rooms = $daySessions
                ->map($roomName)
                ->unique()
                ->sort(fn ($left, $right) => strnatcasecmp($left, $right))
                ->values();

            $timeSlots = $daySessions->groupBy('time')->map(fn ($slotSessions, $time) => [
                'time' => $time,
                'rooms' => $rooms->map(fn ($room) => [
                    'name' => $room,
                    'sessions' => $slotSessions->filter(fn ($session) => $roomName($session) === $room)->values(),
                ]),
            ])->values();

            $days[] = [
                'date' => $date,
                'label' => $label,
                'sessions' => $daySessions,
                'rooms' => $rooms,
                'timeSlots' => $timeSlots,
            ];
        }

        return $days;
    }

    public function render()
    {
        $sessions = ScheduleSession::with(['schedules', 'room', 'categorySession'])->get();

        return view('pages.⚡at-glance.at-glance', [
            'days' => $this->scheduleDays($sessions),
            'downloads' => DownloadSchedule::all(),
        ]);
    }
};
