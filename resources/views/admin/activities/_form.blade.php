@csrf
<div class="space-y-4">
    <div>
        <x-input-label for="name" :value="__('ชื่อกิจกรรม')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $activity->name ?? '')" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="description" :value="__('รายละเอียด')" />
        <textarea id="description" name="description" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full h-32">{{ old('description', $activity->description ?? '') }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>
    <div>
        <x-input-label for="location" :value="__('สถานที่')" />
        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $activity->location ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('location')" />
    </div>
    <div>
        <x-input-label for="start_datetime" :value="__('วัน-เวลา เริ่มต้น')" />
        <x-text-input id="start_datetime" name="start_datetime" type="datetime-local" class="mt-1 block w-full" :value="old('start_datetime', isset($activity->start_datetime) ? \Carbon\Carbon::parse($activity->start_datetime)->format('Y-m-d\TH:i') : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('start_datetime')" />
    </div>
    <div>
        <x-input-label for="end_datetime" :value="__('วัน-เวลา สิ้นสุด')" />
        <x-text-input id="end_datetime" name="end_datetime" type="datetime-local" class="mt-1 block w-full" :value="old('end_datetime', isset($activity->end_datetime) ? \Carbon\Carbon::parse($activity->end_datetime)->format('Y-m-d\TH:i') : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('end_datetime')" />
    </div>
    <div class="flex items-center gap-4">
        <x-primary-button>{{ $buttonText ?? 'บันทึก' }}</x-primary-button>
    </div>
</div>