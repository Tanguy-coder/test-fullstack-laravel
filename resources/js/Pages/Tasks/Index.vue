<template>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <header class="mb-12">
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">
                    Gestionnaire de Tâches
                </h1>
                <p class="mt-2 text-lg text-gray-600">
                    Organisez votre travail avec élégance.
                </p>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Colonne de gauche : Formulaire -->
                <div class="lg:col-span-1">
                    <div class="sticky top-8">
                        <livewire:tasks.quick-task-form />
                    </div>
                </div>

                <!-- Colonne de droite : Liste -->
                <div class="lg:col-span-2">
                    <livewire:tasks.tasks-list />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
// Pas besoin de script spécifique ici pour l'instant,
// Livewire gère ses propres interactions.
</script>
