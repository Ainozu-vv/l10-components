<x-layout>
    <x-section type="success">
        Hello World
    </x-section>
    <x-section type="unsuccessful" class="mt-10">
        Hello World 2
    </x-section>
    <x-section type="doubtful">
        Hello World 3
    </x-section>
    <x-section>
        Hello World 4
    </x-section>

    <h1>Class based components</h1>
    <div class="m-8">
        <x-alert title="Danger" message="Something not ideal might be happening." />
    </div>

    <div class="m-8">
        <x-alert title="Danger" message="Something not ideal might be happening." type="danger">
            <a href="#" class="text-blue-700 underline">Danger URL</a>
        </x-alert>
    </div>
    <div class="m-8">
        <x-alert title="Information" message="Everything is OK." type="success">
            <a href="#" class="text-blue-700 underline">Success URL</a>
        </x-alert>
    </div>
    <div class="m-8">
        <x-alert title="Information" message="Everything is OK." type="success">
            <div>Ügyes voltál</div>
            <div>Szép munka!</div>
        </x-alert>
    </div>
</x-layout>
