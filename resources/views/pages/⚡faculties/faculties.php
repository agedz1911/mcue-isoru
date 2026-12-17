<?php

use App\Models\CategoryFaculty;
use App\Models\Faculty;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Faculties')]
class extends Component
{
    public string $searchTerm = '';
    public string $country = '';
    public string $category = '';
    public int $perPage = 12;
    private const PAGE_SIZE = 12;
    public bool $ready = false;

    public function loadFaculties(): void
    {
        $this->ready = true;
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['searchTerm', 'country', 'category'], true)) {
            $this->perPage = self::PAGE_SIZE;
        }
    }

    public function resetSearch(bool $withFilters = false): void
    {
        $this->reset($withFilters ? ['searchTerm', 'country', 'category'] : ['searchTerm']);
        $this->perPage = self::PAGE_SIZE;
    }

    public function resetFilters(): void
    {
        $this->reset(['country', 'category']);
        $this->perPage = self::PAGE_SIZE;
    }

    public function loadMore(): void
    {
        $this->perPage += self::PAGE_SIZE;
    }

    public function render()
    {
        $faculties = collect();
        $hasMore = false;

        if ($this->ready) {
            $term = addcslashes(trim($this->searchTerm), '%_\\');

            $items = Faculty::with([
                'categoryFaculties',
                'scheduleSessions.room',
                'schedules.scheduleSession.room',
            ])
                ->when($term !== '', fn ($q) => $q->where('name', 'like', "%{$term}%"))
                ->when($this->country !== '', fn ($q) => $q->where('country', $this->country))
                ->when($this->category !== '', fn ($q) => $q->whereHas(
                    'categoryFaculties',
                    fn ($c) => $c->where('category_faculties.id', $this->category)
                ))
                ->orderBy('name')
                ->limit($this->perPage + 1)
                ->get();

            $hasMore = $items->count() > $this->perPage;
            $faculties = $items->take($this->perPage);
        }

        $countries = Faculty::query()->whereNotNull('country')->where('country', '!=', '')
            ->distinct()->orderBy('country')->pluck('country');
        $categories = CategoryFaculty::query()->orderBy('name')->pluck('name', 'id');
        $activeFilters = ($this->country !== '' ? 1 : 0) + ($this->category !== '' ? 1 : 0);

        return view('pages.⚡faculties.faculties', compact('faculties', 'hasMore', 'countries', 'categories', 'activeFilters'));
    }
};
