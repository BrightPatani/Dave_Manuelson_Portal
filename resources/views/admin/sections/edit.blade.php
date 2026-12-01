<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Score settings by section</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            @include('partials.flash')
            <form method="POST" action="{{ route('admin.sections.update') }}" class="bg-white p-6 shadow sm:rounded-lg">
                @csrf
                @method('PUT')
                @foreach (\App\Enums\Section::cases() as $section)
                    <h3 class="font-semibold text-gray-800 {{ $loop->first ? '' : 'mt-6' }}">{{ $section->label() }}</h3>
                    <div class="mt-2 grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label :for="$section->value . '_ca'" value="CA maximum" />
                            <x-text-input :id="$section->value . '_ca'" type="number" min="0" max="100" class="mt-1 block w-full"
                                :name="$section->value . '[ca_max]'" :value="old($section->value . '.ca_max', $settings[$section->value]->ca_max)" required />
                            <x-input-error :messages="$errors->get($section->value . '.ca_max')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label :for="$section->value . '_exam'" value="Exam maximum" />
                            <x-text-input :id="$section->value . '_exam'" type="number" min="0" max="100" class="mt-1 block w-full"
                                :name="$section->value . '[exam_max]'" :value="old($section->value . '.exam_max', $settings[$section->value]->exam_max)" required />
                            <x-input-error :messages="$errors->get($section->value . '.exam_max')" class="mt-2" />
                        </div>
                    </div>
                @endforeach
                <div class="mt-6"><x-primary-button>Save</x-primary-button></div>
            </form>
        </div>
    </div>
</x-app-layout>