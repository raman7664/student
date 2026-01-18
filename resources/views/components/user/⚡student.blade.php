<?php

use Livewire\Component;
use App\Models\Contact;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;
    public  $search ;
    protected $updatesQueryString=['search'];

    public function updatingSearch(){
        $this->resetPage();
    }

    public function getStudentsProperty()
    {
        return Contact::when($this->search, function($query){
            $query->where(function($q){
                $q->where('name', 'like', $this->search.'%')
                ->orWhere('contact','like',$this->search.'%');
            });
        })->orderBy('id', 'asc')
        ->paginate(20);
    }
};
?>

<div class="p-6 bg-gray-100 min-h-screen">

    <!-- Header -->
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                🎓 Student List
            </h1>

            <!-- Search Box -->
            <div class="relative w-full sm:w-80">
                <input type="text" wire:model.live="search" placeholder="Search by name or contact..."
                    class="w-full pl-10 pr-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none" />
                <span class="absolute left-3 top-2.5 text-gray-400">
                    🔍
                </span>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="border">
                    <tr class="bg-gray-50 text-left text-sm text-gray-600">
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Contact</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->students as $student)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ $student->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $student->name }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $student->contact }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-6 text-gray-500">
                                ❌ No students found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>