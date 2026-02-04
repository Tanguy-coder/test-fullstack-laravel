<div>
    @if(count($tasks) > 0)
        <div class="space-y-4">
            @foreach($tasks as $task)
                <div class="bg-white p-4 rounded-lg shadow">
                    <h3>{{ $task->title }}</h3>
                    <p>{{ $task->description }}</p>
                    <!-- Afficher les autres propriétés -->
                </div>
            @endforeach
        </div>

        <!-- Pagination Livewire -->
        <div class="mt-4">
            {{-- Utiliser la pagination Livewire --}}
        </div>
    @else
        <p>Aucune tâche trouvée</p>
    @endif
</div>
