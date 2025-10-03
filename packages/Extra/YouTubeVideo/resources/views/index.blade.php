<x-admin::layouts>
    <x-slot:title>
        YouTube Gallery
    </x-slot>

    <div class="flex justify-between items-center">
        <p class="text-xl font-bold">YouTube Gallery</p>

        <a href="{{ route('admin.youtube.create') }}">
            <div class="primary-button">Add Video</div>
        </a>
    </div>

    <x-admin::datagrid src="{{ route('admin.youtube.index') }}" />
</x-admin::layouts>
