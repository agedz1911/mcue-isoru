<?php

use App\Models\ScheduleSession;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Program Details')]
class extends Component
{
    public ScheduleSession $session;

    public function mount(ScheduleSession $session): void
    {
        $this->session = $session;
    }

    public function render()
    {
        $this->session->load([
            'categorySession',
            'room',
            'faculties',
            'schedules' => fn ($query) => $query->orderBy('sort')->orderBy('id'),
            'schedules.faculties',
        ]);

        return view('pages.⚡schedule.schedule', [
            'panelists' => $this->session->schedules
                ->flatMap(fn ($schedule) => $schedule->faculties)
                ->unique('id'),
        ]);
    }
};