<x-admin::layouts>
    <x-slot:title>
        Add Video
    </x-slot>

    <x-admin::form :action="route('admin.youtube.store')">
        <div class="flex gap-4 justify-between items-center">
            <p class="text-xl font-bold">Add Video</p>

            <div class="flex gap-x-2.5">
                <a href="{{ route('admin.youtube.index') }}" class="transparent-button">Back</a>
                <button type="submit" class="primary-button">Save</button>
            </div>
        </div>

        <div class="mt-5 bg-white dark:bg-cherry-900 rounded box-shadow p-4">
            <x-admin::form.control-group>
                <x-admin::form.control-group.label class="required">Title</x-admin::form.control-group.label>
                <x-admin::form.control-group.control type="text" name="name" rules="required" :value="old('name')" />
                <x-admin::form.control-group.error control-name="name" />
            </x-admin::form.control-group>

            <x-admin::form.control-group>
                <x-admin::form.control-group.label class="required">Link</x-admin::form.control-group.label>
                <x-admin::form.control-group.control type="text" name="url" rules="required|url" :value="old('url')" />
                <x-admin::form.control-group.error control-name="url" />
            </x-admin::form.control-group>
        </div>
    </x-admin::form>
</x-admin::layouts>
